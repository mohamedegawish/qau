<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Course;
use App\Models\CourseIlo;
use App\Models\CourseSpecification;

trait HandlesCourseSpecificationForm
{
    protected function saveCourseSpecificationDraft(Course $course, array $data): CourseSpecification
    {
        $spec = $course->courseSpecification()->firstOrCreate(
            ['course_id' => $course->id],
            ['status' => CourseSpecification::STATUS_DRAFT]
        );

        $this->syncCourseIlosFromPayload($course, $data);

        $spec->update([
            'academic_year'        => $data['academic_year'] ?? $spec->academic_year,
            'basic_info'           => $this->mergeBasicInfo($spec->basic_info, is_array($data['basic_info'] ?? null) ? $data['basic_info'] : []),
            'course_objectives'    => $data['course_objectives'] ?? $spec->course_objectives,
            'ilos_knowledge'       => $this->processTableItems($data['ilos_knowledge'] ?? []),
            'ilos_intellectual'    => $this->processTableItems($data['ilos_intellectual'] ?? []),
            'ilos_professional'    => $this->processTableItems($data['ilos_professional'] ?? []),
            'ilos_general'         => $this->processTableItems($data['ilos_general'] ?? []),
            'course_content'       => $this->processTableItems($data['course_content'] ?? []),
            'teaching_methods'     => $this->processTableItems($data['teaching_methods'] ?? []),
            'teaching_methods_limited' => $data['teaching_methods_limited'] ?? $spec->teaching_methods_limited,
            'assessment_methods'   => $this->processAssessmentMethodRows($data['assessment_methods'] ?? []),
            'assessment_schedule'  => $this->processTableItems($data['assessment_schedule'] ?? []),
            'assessment_weighting' => $this->processTableItems($data['assessment_weighting'] ?? []),
            'references'           => $data['references'] ?? $spec->references,
            'reference_items'      => $this->processTableItems($data['reference_items'] ?? []),
            'prerequisites'        => $this->processTableItems($data['prerequisites'] ?? []),
            'skills_matrix'        => $this->processSkillsMatrixRows($data['skills_matrix'] ?? []),
            'signatory_name'       => $data['signatory_name'] ?? $spec->signatory_name,
            'signatory_date'       => array_key_exists('signatory_date', $data)
                ? ($data['signatory_date'] ?: null)
                : $spec->signatory_date,
        ]);

        return $spec->fresh();
    }

    protected function syncCourseIlosFromPayload(Course $course, array $data): void
    {
        $categories = [
            'ilos_knowledge'    => 'knowledge',
            'ilos_intellectual' => 'intellectual',
            'ilos_professional' => 'professional',
            'ilos_general'      => 'general',
        ];

        $wantedKeys = [];

        foreach ($categories as $formKey => $category) {
            foreach ($data[$formKey] ?? [] as $item) {
                if (! is_array($item)) {
                    continue;
                }
                $code = trim((string) ($item['code'] ?? ''));
                $desc = trim((string) ($item['desc'] ?? ''));
                if ($code === '' || $desc === '') {
                    continue;
                }
                $wantedKeys[$category.'|'.$code] = true;

                CourseIlo::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'category'  => $category,
                        'code'      => $code,
                    ],
                    ['description' => $desc]
                );
            }
        }

        foreach ($course->ilos()->get() as $ilo) {
            $key = $ilo->category.'|'.$ilo->code;
            if (! isset($wantedKeys[$key])) {
                $ilo->delete();
            }
        }
    }

    protected function mergeBasicInfo(?array $previous, array $submitted): array
    {
        $b = array_merge($previous ?? [], $submitted);
        $out = [
            'program' => trim((string) ($b['program'] ?? '')),
        ];
        foreach (['lectures', 'tutorials', 'practical', 'total_per_week'] as $key) {
            if (! array_key_exists($key, $b)) {
                continue;
            }
            $v = $b[$key];
            if ($v === '' || $v === null) {
                $out[$key] = null;
            } elseif (is_numeric($v)) {
                $out[$key] = $v + 0;
            } else {
                $out[$key] = trim((string) $v);
            }
        }

        return $out;
    }

    protected function processAssessmentMethodRows(array $items): array
    {
        if (! is_array($items)) {
            return [];
        }
        $out = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $method = trim((string) ($item['method'] ?? ''));
            $ilos = CourseSpecification::normalizeIloList($item['ilos'] ?? []);
            if ($method === '' && $ilos === []) {
                continue;
            }
            $out[] = [
                'method' => $method,
                'ilos'   => $ilos,
            ];
        }

        return $out;
    }

    protected function processSkillsMatrixRows(array $items): array
    {
        if (! is_array($items)) {
            return [];
        }
        $keys = ['knowledge', 'intellectual', 'professional', 'general'];
        $out = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $row = [
                'content' => trim((string) ($item['content'] ?? '')),
                'week'    => trim((string) ($item['week'] ?? '')),
            ];
            foreach ($keys as $k) {
                $row[$k] = CourseSpecification::normalizeIloList($item[$k] ?? []);
            }
            if ($row['content'] === '' && $row['week'] === ''
                && $row['knowledge'] === [] && $row['intellectual'] === []
                && $row['professional'] === [] && $row['general'] === []) {
                continue;
            }
            $out[] = $row;
        }

        return $out;
    }

    protected function processTableItems(array $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        return array_values(array_filter($items, function ($item) {
            if (! is_array($item)) {
                return false;
            }

            return count(array_filter(array_values($item), function ($v) {
                if (is_array($v)) {
                    return count(array_filter($v, fn ($x) => $x !== null && $x !== '')) > 0;
                }

                return $v !== null && $v !== '';
            })) > 0;
        }));
    }
}
