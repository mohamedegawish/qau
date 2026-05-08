<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\AnnualFacultyReport;
use App\Models\Course;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnualReportController extends Controller
{
    public function index()
    {
        $reports = AnnualFacultyReport::where('user_id', Auth::id())
            ->orderBy('academic_year', 'desc')
            ->get();

        return view('doctor.annual-reports.index', compact('reports'));
    }

    public function create()
    {
        $year = date('Y') . '-' . (date('Y') + 1);

        $existing = AnnualFacultyReport::where('user_id', Auth::id())
            ->where('academic_year', $year)
            ->first();

        if ($existing) {
            return redirect()->route('doctor.annual-reports.show', $existing);
        }

        return view('doctor.annual-reports.show', [
            'report'         => new AnnualFacultyReport(['academic_year' => $year]),
            'isNew'          => true,
            'assignedCourses' => $this->getAssignedCourses(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['academic_year' => 'required|string|max:20']);

        $exists = AnnualFacultyReport::where('user_id', Auth::id())
            ->where('academic_year', $data['academic_year'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'An annual report for this academic year already exists.');
        }

        $report = AnnualFacultyReport::create([
            'user_id'       => Auth::id(),
            'academic_year' => $data['academic_year'],
            'status'        => 'draft',
            'signatory_name' => Auth::user()->name,
            'signatory_date' => now(),
        ]);

        return redirect()->route('doctor.annual-reports.show', $report);
    }

    public function show(AnnualFacultyReport $annualReport)
    {
        $this->authorizeReport($annualReport);

        return view('doctor.annual-reports.show', [
            'report'          => $annualReport,
            'isNew'           => false,
            'assignedCourses' => $this->getAssignedCourses(),
        ]);
    }

    public function update(Request $request, AnnualFacultyReport $annualReport)
    {
        $this->authorizeReport($annualReport);

        if ($annualReport->status === 'approved') {
            return response()->json(['message' => 'Cannot edit an approved report.'], 403);
        }

        $data = $request->validate([
            'academic_year'             => 'required|string|max:20',
            'report_number'             => 'nullable|string|max:50',
            'undergraduate_courses'     => 'nullable|array',
            'described_courses'         => 'nullable|boolean',
            'submitted_course_reports'  => 'nullable|boolean',
            'converted_to_elearning'    => 'nullable|boolean',
            'submitted_annual_plan'     => 'nullable|boolean',
            'has_cv_online'             => 'nullable|boolean',
            'postgraduate_courses'      => 'nullable|array',
            'published_research_count'  => 'nullable|integer|min:0',
            'authored_books_count'      => 'nullable|integer|min:0',
            'translated_books_count'    => 'nullable|integer|min:0',
            'supervised_theses_count'   => 'nullable|integer|min:0',
            'research_projects_count'   => 'nullable|integer|min:0',
            'seminars_count'            => 'nullable|integer|min:0',
            'conferences_count'         => 'nullable|integer|min:0',
            'university_committees'     => 'nullable|array',
            'community_activities'      => 'nullable|array',
            'performance_development'   => 'nullable|string',
            'signatory_name'            => 'nullable|string|max:200',
            'signatory_date'            => 'nullable|date',
        ]);

        $annualReport->update($data);

        return response()->json(['message' => 'تم الحفظ بنجاح.']);
    }

    public function submit(AnnualFacultyReport $annualReport)
    {
        $this->authorizeReport($annualReport);

        if (! in_array($annualReport->status, ['draft', 'rejected'])) {
            return back()->with('error', 'This report cannot be submitted.');
        }

        $annualReport->update(['status' => 'submitted']);

        return redirect()->route('doctor.annual-reports.index')
            ->with('success', 'Annual report submitted successfully for review.');
    }

    public function pdf(AnnualFacultyReport $annualReport)
    {
        $this->authorizeReport($annualReport);

        return PdfGeneratorService::annualFacultyReport($annualReport)
            ->stream('Annual_Report_' . $annualReport->academic_year . '.pdf', ['Attachment' => false]);
    }

    private function authorizeReport(AnnualFacultyReport $report): void
    {
        if ($report->user_id !== Auth::id()) {
            abort(403);
        }
    }

    private function getAssignedCourses(): array
    {
        return Auth::user()
            ->courses()
            ->where('course_assignments.academic_year', 'LIKE', date('Y') . '%')
            ->get(['courses.id', 'courses.name', 'courses.code'])
            ->map(fn($c) => [
                'id'   => $c->id,
                'name' => $c->getTranslation('name', 'en'),
                'code' => $c->code,
            ])
            ->toArray();
    }
}
