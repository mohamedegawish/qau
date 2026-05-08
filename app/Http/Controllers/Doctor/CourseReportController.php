<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseReportController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $myCourses = $user->courses()
            ->with(['department.faculty', 'courseReports' => function($query) {
                $query->latest('academic_year'); // Get latest reports first
            }])
            ->paginate(15);

        return view('doctor.reports.index', compact('myCourses'));
    }

    public function show(Course $course)
    {
        if (!auth()->user()->courses->contains($course->id)) {
            abort(403);
        }

        $course->load('department.faculty');
        
        $report = $course->courseReports()->whereIn('status', ['draft', 'rejected'])->first();
        if (!$report) {
            $report = $course->courseReports()->create([
                'status' => 'draft',
                'academic_year' => now()->year . '/' . (now()->year + 1),
                'basic_info' => [
                    'specialization' => $course->department->getTranslation('name','en'),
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

        return view('doctor.reports.show', compact('course', 'report'));
    }

    public function update(Request $request, Course $course)
    {
        if (!auth()->user()->courses->contains($course->id)) {
            abort(403);
        }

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

        return back()->with('success', 'Course report saved successfully.');
    }

    public function submit(Course $course)
    {
        if (!auth()->user()->courses->contains($course->id)) {
            abort(403);
        }

        $report = $course->courseReports()->whereIn('status', ['draft', 'rejected'])->firstOrFail();
        
        $report->update([
            'status' => 'under_review',
            'submitted_at' => now(),
            'rejection_reason' => null
        ]);

        return redirect()->route('doctor.reports.index')->with('success', 'Course report submitted for review successfully.');
    }

    public function preview(Course $course)
    {
        if (!auth()->user()->courses->contains($course->id)) {
            abort(403);
        }

        // Get the latest report
        $report = $course->courseReports()->latest()->firstOrFail();
        return view('doctor.reports.preview', compact('course', 'report'));
    }

    private function processTableItems($items)
    {
        if (!is_array($items)) return [];
        return array_values(array_filter($items, function($item) {
            return count(array_filter(array_values($item))) > 0;
        }));
    }
}
