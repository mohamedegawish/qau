<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Concerns\HandlesCourseSpecificationForm;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSpecification;
use App\Models\CourseReport;
use Illuminate\Http\Request;

class MyCourseController extends Controller
{
    use HandlesCourseSpecificationForm;

    /**
     * List the department head's own courses (as a doctor).
     */
    public function index()
    {
        $user = auth()->user();
        abort_unless($user->hasRole('doctor'), 403, 'You do not have access permission.');

        $myCourses = $user->doctorCourses()
            ->with(['department', 'courseSpecification', 'courseReports'])
            ->get();

        return view('department-head.my-courses.index', compact('myCourses'));
    }

    /**
     * Show course specification form for a course assigned to the DH as doctor.
     */
    public function showSpecification(Course $course)
    {
        $user = auth()->user();
        abort_unless($user->hasRole('doctor'), 403);
        abort_unless($user->doctorCourses()->where('courses.id', $course->id)->exists(), 403,
            'This course is not assigned to you.');

        $course->load(['department.faculty.university', 'department.academicPrograms', 'department.head', 'courseSpecification']);

        $spec = $course->courseSpecification()->firstOrCreate(
            ['course_id' => $course->id],
            ['status' => CourseSpecification::STATUS_DRAFT]
        );

        $departmentPrograms = $course->department->academicPrograms()->with('programSpecification')->get();

        return view('department-head.my-courses.specification', compact('course', 'spec', 'departmentPrograms'));
    }

    /**
     * Update the course specification.
     */
    public function updateSpecification(Request $request, Course $course)
    {
        $user = auth()->user();
        abort_unless($user->hasRole('doctor'), 403);
        abort_unless($user->doctorCourses()->where('courses.id', $course->id)->exists(), 403);

        $spec = $course->courseSpecification;
        if ($spec && in_array($spec->status, [CourseSpecification::STATUS_UNDER_REVIEW, CourseSpecification::STATUS_APPROVED], true)) {
            return back()->with('error', 'Cannot edit specification while it is under review or approved.');
        }

        $this->saveCourseSpecificationDraft($course, $request->all());

        return back()->with('success', 'Course Specification saved successfully as draft.');
    }

    /**
     * Submit the course specification for review.
     */
    public function submitSpecification(Course $course)
    {
        $user = auth()->user();
        abort_unless($user->hasRole('doctor'), 403);
        abort_unless($user->doctorCourses()->where('courses.id', $course->id)->exists(), 403);

        $spec = $course->courseSpecification;
        abort_if(!$spec, 422, 'No specification exists for this course.');
        abort_if(!in_array($spec->status, ['draft', 'rejected']), 422);

        $spec->update(['status' => 'under_review', 'submitted_at' => now()]);

        return back()->with('success', 'Course Specification submitted for review.');
    }

    /**
     * Show course report form.
     */
    public function showReport(Course $course)
    {
        $user = auth()->user();
        abort_unless($user->hasRole('doctor'), 403);
        abort_unless($user->doctorCourses()->where('courses.id', $course->id)->exists(), 403);

        $course->load(['department.faculty']);
        
        $report = $course->courseReports()->whereIn('status', ['draft', 'rejected'])->first();
        if (!$report) {
            $report = $course->courseReports()->create([
                'status' => 'draft',
                'academic_year' => now()->year . '/' . (now()->year + 1),
                'basic_info' => [
                    'specialization' => $course->department->getTranslation('name','en') ?: $course->department->getTranslation('name','ar'),
                    'level' => '',
                    'committee' => '',
                    'external_examiner' => 'not_available',
                    'lecturers_count' => 1
                ],
                'student_statistics' => [
                    'enrolled' => 0, 'attended' => 0, 'passed' => 0, 'failed' => 0,
                    'grades' => ['excellent' => 0, 'very_good' => 0, 'good' => 0, 'pass' => 0]
                ],
                'teaching_info' => [
                    'topics' => [['topic' => '', 'taught' => true]],
                    'completion' => 100,
                    'commitment' => 'high',
                    'coverage' => 'high',
                    'methods' => [],
                    'assessment' => ''
                ],
                'resources_info' => [
                    'references' => 'available',
                    'aid' => 'available',
                    'materials' => 'available'
                ],
                'development_implementation' => [
                    'implemented' => '',
                    'not_implemented' => ''
                ],
                'action_plan' => [['area' => '', 'action' => '', 'timing' => '', 'responsible' => '']]
            ]);
        }

        return view('department-head.my-courses.report', compact('course', 'report'));
    }

    /**
     * Update the course report.
     */
    public function updateReport(Request $request, Course $course)
    {
        $user = auth()->user();
        abort_unless($user->hasRole('doctor'), 403);
        abort_unless($user->doctorCourses()->where('courses.id', $course->id)->exists(), 403);

        $report = $course->courseReports()->whereIn('status', ['draft', 'rejected'])->firstOrFail();
        $data = $request->all();

        // Process dynamic tables
        if (isset($data['teaching_info']['topics'])) {
            $data['teaching_info']['topics'] = $this->processTableItems($data['teaching_info']['topics']);
        }
        if (isset($data['action_plan'])) {
            $data['action_plan'] = $this->processTableItems($data['action_plan']);
        }

        $report->update([
            'academic_year'              => $data['academic_year'] ?? $report->academic_year,
            'basic_info'                 => $data['basic_info'] ?? $report->basic_info,
            'student_statistics'         => $data['student_statistics'] ?? $report->student_statistics,
            'teaching_info'              => $data['teaching_info'] ?? $report->teaching_info,
            'resources_info'             => $data['resources_info'] ?? $report->resources_info,
            'admin_constraints'          => $data['admin_constraints'] ?? '',
            'student_evaluation_results' => $data['student_evaluation_results'] ?? '',
            'external_reviewer_comments' => $data['external_reviewer_comments'] ?? '',
            'development_implementation' => $data['development_implementation'] ?? $report->development_implementation,
            'action_plan'                => $data['action_plan'] ?? $report->action_plan,
            'improvement_proposals'      => $data['improvement_proposals'] ?? '',
            'difficulties'               => $data['difficulties'] ?? '',
            'course_effectiveness'       => $data['course_effectiveness'] ?? '',
            'signatory_name'             => $data['signatory_name'] ?? $report->signatory_name,
            'signatory_date'             => $data['signatory_date'] ?? $report->signatory_date,
        ]);

        return back()->with('success', 'Report data saved successfully.');
    }

    private function processTableItems($items)
    {
        if (!is_array($items)) return [];
        return array_values(array_filter($items, function($item) {
            return count(array_filter(array_values($item))) > 0;
        }));
    }
}
