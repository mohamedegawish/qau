<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\Course;
use App\Models\CourseReport;
use App\Models\CourseSpecification;
use App\Models\Department;
use App\Models\ProgramReport;
use App\Models\ProgramSpecification;
use App\Models\User;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Main Reports dashboard with filters.
     */
    public function index(Request $request)
    {
        // ──── Filters ────
        $programId    = $request->get('program_id');
        $courseId      = $request->get('course_id');
        $academicYear = $request->get('academic_year');
        $status       = $request->get('status');
        $reportType   = $request->get('report_type'); // program_spec, program_report, course_spec, course_report
        $tab          = $request->get('tab', 'all');

        // ──── Global Stats ────
        $stats = [
            'programs_count'      => AcademicProgram::count(),
            'users_count'         => User::count(),
            'departments_count'   => Department::count(),
            'program_specs'       => ProgramSpecification::count(),
            'program_reports'     => ProgramReport::count(),
            'course_specs'        => CourseSpecification::count(),
            'course_reports'      => CourseReport::count(),
            'approved_specs'      => ProgramSpecification::where('status', 'approved')->count(),
            'under_review_specs'  => ProgramSpecification::where('status', 'under_review')->count(),
        ];

        // ──── Program Specifications (Form 13) ────
        $programSpecsQuery = ProgramSpecification::with('academicProgram.department');
        if ($programId)    $programSpecsQuery->where('academic_program_id', $programId);
        if ($status)       $programSpecsQuery->where('status', $status);
        if ($academicYear) $programSpecsQuery->whereYear('created_at', $academicYear);
        $programSpecs = $programSpecsQuery->latest()->get();

        // ──── Program Reports (Form 15) ────
        $programReportsQuery = ProgramReport::with('academicProgram.department');
        if ($programId)    $programReportsQuery->where('academic_program_id', $programId);
        if ($status)       $programReportsQuery->where('status', $status);
        if ($academicYear) $programReportsQuery->where('academic_year', $academicYear);
        $programReports = $programReportsQuery->latest()->get();

        // ──── Course Specifications ────
        $courseSpecsQuery = CourseSpecification::with('course.department');
        if ($courseId) $courseSpecsQuery->where('course_id', $courseId);
        if ($status)   $courseSpecsQuery->where('status', $status);
        if ($academicYear) $courseSpecsQuery->where('academic_year', $academicYear);
        $courseSpecs = $courseSpecsQuery->latest()->get();

        // ──── Course Reports ────
        $courseReportsQuery = CourseReport::with('course.department');
        if ($courseId) $courseReportsQuery->where('course_id', $courseId);
        if ($status)   $courseReportsQuery->where('status', $status);
        if ($academicYear) $courseReportsQuery->where('academic_year', $academicYear);
        $courseReports = $courseReportsQuery->latest()->get();

        // ──── Filter Options ────
        $programs = AcademicProgram::orderBy('id')->get();
        $courses  = Course::orderBy('id')->get();
        $years    = collect(range(date('Y'), date('Y') - 5))->map(fn($y) => "$y/" . ($y + 1));

        return view('admin.reports.index', compact(
            'stats', 'tab',
            'programSpecs', 'programReports', 'courseSpecs', 'courseReports',
            'programs', 'courses', 'years',
            'programId', 'courseId', 'academicYear', 'status', 'reportType'
        ));
    }

    /**
     * Export CSV/Excel for a given type.
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'programs');

        if ($type === 'programs') {
            $data = AcademicProgram::with('department')->get();
            $filename = 'programs_report.csv';
            $headers = ['ID', 'Name', 'Department', 'Created At'];

            $callback = function () use ($data, $headers) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM for UTF-8
                fputcsv($file, $headers);
                foreach ($data as $row) {
                    fputcsv($file, [$row->id, $row->name, $row->department->name ?? '', $row->created_at]);
                }
                fclose($file);
            };
        } elseif ($type === 'program_specs') {
            $data = ProgramSpecification::with('academicProgram.department')->get();
            $filename = 'program_specifications.csv';
            $headers = ['ID', 'Program', 'Department', 'Status', 'Submitted At', 'Created At'];

            $callback = function () use ($data, $headers) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
                fputcsv($file, $headers);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id,
                        $row->academicProgram?->name ?? '',
                        $row->academicProgram?->department?->name ?? '',
                        $row->status_label,
                        $row->submitted_at,
                        $row->created_at,
                    ]);
                }
                fclose($file);
            };
        } elseif ($type === 'program_reports') {
            $data = ProgramReport::with('academicProgram.department')->get();
            $filename = 'program_reports.csv';
            $headers = ['ID', 'Program', 'Academic Year', 'Status', 'Created At'];

            $callback = function () use ($data, $headers) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
                fputcsv($file, $headers);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id,
                        $row->academicProgram?->name ?? '',
                        $row->academic_year,
                        $row->status_label,
                        $row->created_at,
                    ]);
                }
                fclose($file);
            };
        } elseif ($type === 'course_specs') {
            $data = CourseSpecification::with('course.department')->get();
            $filename = 'course_specifications.csv';
            $headers = ['ID', 'Course', 'Code', 'Status', 'Created At'];

            $callback = function () use ($data, $headers) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
                fputcsv($file, $headers);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id,
                        $row->course?->name ?? '',
                        $row->course?->code ?? '',
                        $row->status_label,
                        $row->created_at,
                    ]);
                }
                fclose($file);
            };
        } else {
            return back()->with('error', 'Export type not supported yet.');
        }

        return response()->stream($callback, 200, [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ]);
    }

    /**
     * Generate PDF for a Program Specification.
     */
    public function programSpecPdf(ProgramSpecification $spec)
    {
        $spec->load('academicProgram.department.faculty.university');
        $pdf = PdfGeneratorService::officialProgramSpecification($spec);
        return $pdf->download("program_specification_{$spec->id}.pdf");
    }

    /**
     * Generate PDF for a Program Report.
     */
    public function programReportPdf(ProgramReport $report)
    {
        $report->load('academicProgram.department.faculty.university');
        $pdf = PdfGeneratorService::officialProgramReport($report);
        return $pdf->download("program_report_{$report->id}.pdf");
    }

    /**
     * Generate PDF for a Course Specification (Official Form 12).
     */
    public function courseSpecPdf(CourseSpecification $spec)
    {
        $spec->load('course.department.faculty.university');
        $pdf = PdfGeneratorService::officialCourseSpecification($spec);
        return $pdf->download("course_specification_{$spec->course->code}.pdf");
    }

    /**
     * Alias for generatePdf by courseId (Official Form 12).
     */
    public function generatePdf($courseId)
    {
        $course = Course::findOrFail($courseId);
        $spec = CourseSpecification::where('course_id', $courseId)->latest()->firstOrFail();
        
        return $this->courseSpecPdf($spec);
    }

    /**
     * Generate PDF for a Course Report.
     */
    public function courseReportPdf(CourseReport $report)
    {
        $report->load('course.department.faculty.university');
        $pdf = PdfGeneratorService::courseReport($report);
        return $pdf->download("course_report_{$report->id}.pdf");
    }

    /**
     * Generate PDF for an Annual Faculty Plan.
     */
    public function annualPlanPdf(\App\Models\AnnualFacultyPlan $plan)
    {
        $plan->load('user.department.faculty.university');
        $pdf = PdfGeneratorService::annualFacultyPlan($plan);
        $userName = $plan->user?->name ?? 'Unknown';
        return $pdf->download("annual_plan_{$userName}_{$plan->academic_year}.pdf");
    }
}
