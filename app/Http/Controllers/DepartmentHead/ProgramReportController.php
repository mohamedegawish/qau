<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\ProgramReport;
use Illuminate\Http\Request;

class ProgramReportController extends Controller
{
    /**
     * Show the Form 15 wizard for a program.
     */
    public function show(AcademicProgram $program)
    {
        if (!auth()->user()->hasRole('super_admin')) {
            abort_unless($program->head_id === auth()->id(), 403, 'You do not have permission to access this program.');
        }

        $program->load(['department.faculty.university']);

        $report = $program->programReports()->firstOrCreate(
            ['academic_program_id' => $program->id],
            ['status' => 'draft']
        );

        return view('department-head.reports.show', compact('program', 'report'));
    }

    /**
     * Save/update the Form 15 report (all sections).
     */
    public function update(Request $request, AcademicProgram $program)
    {
        if (!auth()->user()->hasRole('super_admin')) {
            abort_unless($program->head_id === auth()->id(), 403);
        }

        $program->load(['department.faculty']);

        $report = $program->programReports()->firstOrCreate(
            ['academic_program_id' => $program->id]
        );

        $data = [];

        // Meta
        $data['academic_year'] = $request->input('academic_year');
        
        // A- Basic Information
        $data['program_title'] = ['ar' => $program->getTranslation('name','ar'), 'en' => $program->getTranslation('name','en')];
        $data['specialty'] = ['ar' => $program->department->getTranslation('name','ar'), 'en' => $program->department->getTranslation('name','en')];
        $data['duration'] = $request->input('duration');
        $data['credit_hours'] = $request->input('credit_hours');
        $data['examiners_committee_basis'] = array_values(array_filter($request->input('examiners_committee_basis', [])));
        $data['external_examiner_system'] = array_values(array_filter($request->input('external_examiner_system', [])));

        // B- Specialized Information
        $data['statistics_data'] = $request->input('statistics_data', []);
        $data['academic_standards_data'] = $request->input('academic_standards_data', []);
        $data['student_assessment_data'] = $request->input('student_assessment_data', []);
        $data['learning_resources_data'] = $request->input('learning_resources_data', []);
        $data['quality_management_data'] = $request->input('quality_management_data', []);
        $data['development_proposals_data'] = $this->processTableItems($request->input('development_proposals_data', []));

        // Signature
        $data['signatory_name']  = $request->input('signatory_name');
        $data['signatory_date']  = $request->input('signatory_date');

        // Status
        $data['status'] = 'draft';

        $report->update($data);

        return back()->with('success', 'Program Report (Form 15) saved successfully as draft.');
    }

    /**
     * Submit the report for review.
     */
    public function submit(AcademicProgram $program)
    {
        if (!auth()->user()->hasRole('super_admin')) {
            abort_unless($program->head_id === auth()->id(), 403);
        }

        $report = $program->programReports()->first();
        abort_if(!$report, 422, 'No report exists for this program.');
        abort_if(!in_array($report->status, ['draft', 'rejected']), 422, 'Only draft reports can be submitted.');

        $report->update(['status' => 'under_review', 'submitted_at' => now()]);

        return back()->with('success', 'Report submitted for review and approval.');
    }

    /**
     * Show the print-friendly preview of Form 15.
     */
    public function preview(AcademicProgram $program)
    {
        if (!auth()->user()->hasRole('super_admin')) {
            abort_unless($program->head_id === auth()->id(), 403);
        }

        $program->load(['department.faculty.university']);

        $report = $program->programReports()->first();
        abort_if(!$report, 404, 'No report has been created for this program yet.');

        return view('department-head.reports.preview', compact('program', 'report'));
    }

    /**
     * Filter and clean table row items (remove empty rows).
     */
    private function processTableItems(array $items): array
    {
        return array_values(array_filter($items, function ($item) {
            if (!is_array($item)) return false;
            // Keep row if any field has a non-empty value
            foreach ($item as $value) {
                if (!empty($value)) return true;
            }
            return false;
        }));
    }
}
