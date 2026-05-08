<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\Course;
use App\Models\ProgramSpecification;
use Illuminate\Http\Request;

class ProgramSpecificationController extends Controller
{
    /**
     * Show the Form 13 wizard for a program.
     */
    public function show(AcademicProgram $program)
    {
        // Super admin can access any program
        if (!auth()->user()->hasRole('super_admin')) {
            abort_unless($program->head_id === auth()->id(), 403, 'You do not have permission to access this program.');
        }

        $program->load(['department.faculty.university']);

        $spec = $program->programSpecification ?? new ProgramSpecification([
            'academic_program_id' => $program->id,
            'status'              => 'draft',
        ]);

        $courses = Course::where('department_id', $program->department_id)
            ->with(['content', 'doctors'])
            ->get();

        return view('department-head.specifications.show', compact('program', 'spec', 'courses'));
    }

    /**
     * Save/update the Form 13 specification (all sections).
     */
    public function update(Request $request, AcademicProgram $program)
    {
        if (!auth()->user()->hasRole('super_admin')) {
            abort_unless($program->head_id === auth()->id(), 403);
        }

        $program->load(['department.faculty']);

        // Process all JSON array fields from the form
        $data = [];

        // A- Basic Information (auto-filled from program)
        $data['program_title'] = $program->getTranslations('name');
        $data['program_type']  = ['ar' => $program->program_type_label ?? '', 'en' => $program->program_type ?? ''];
        $data['coordinator_name'] = $request->input('coordinator_name');
        $data['approval_date'] = $request->input('approval_date');

        // B-1: General Objectives
        $data['general_objectives'] = array_values(array_filter($request->input('general_objectives', [])));

        // B-2: Intended Learning Outcomes (ILOs)
        $data['ilos_knowledge']    = $this->processIloItems($request->input('ilos_knowledge', []));
        $data['ilos_intellectual'] = $this->processIloItems($request->input('ilos_intellectual', []));
        $data['ilos_professional'] = $this->processIloItems($request->input('ilos_professional', []));
        $data['ilos_general']      = $this->processIloItems($request->input('ilos_general', []));

        // B-3: Academic Standards
        $data['academic_standards'] = array_values(array_filter($request->input('academic_standards', [])));

        // B-4: Reference Points
        $data['reference_points'] = array_values(array_filter($request->input('reference_points', [])));

        // B-5: Program Structure
        $data['program_duration'] = $request->input('program_duration');
        $data['program_structure'] = $request->input('program_structure', []);
        $data['courses_distribution'] = $request->input('courses_distribution', []);
        $data['program_levels_data'] = $this->processTableItems($request->input('program_levels_data', []));

        // B-6: Course Tables
        $data['required_courses_data']     = $this->processTableItems($request->input('required_courses_data', []));
        $data['transitional_courses_data'] = $this->processTableItems($request->input('transitional_courses_data', []));
        $data['elective_courses_data']     = $this->processTableItems($request->input('elective_courses_data', []));

        // B-7: Course Contents
        $data['course_contents_summary'] = $this->processTableItems($request->input('course_contents_summary', []));

        // B-8: Admission Requirements
        $data['admission_requirements'] = array_values(array_filter($request->input('admission_requirements', [])));

        // B-9: Regulatory Rules
        $data['completion_rules'] = array_values(array_filter($request->input('completion_rules', [])));

        // B-10: Student Assessment Methods
        $data['student_assessment_methods'] = $this->processTableItems($request->input('student_assessment_methods', []));

        // B-11: Program Evaluation Summary
        $data['program_evaluation_summary'] = $this->processTableItems($request->input('program_evaluation_summary', []));

        // B-12: Skill & Knowledge Matrix
        $data['skill_matrix_data'] = $request->input('skill_matrix_data', []);

        // Signature
        $data['signatory_name']  = $request->input('signatory_name');
        $data['signatory_title'] = $request->input('signatory_title');
        $data['signatory_date']  = $request->input('signatory_date');

        // Status
        $data['status'] = 'draft';

        ProgramSpecification::updateOrCreate(
            ['academic_program_id' => $program->id],
            $data
        );

        return back()->with('success', 'Program Specification (Form 13) saved successfully as draft.');
    }

    /**
     * Submit the specification for review.
     */
    public function submit(AcademicProgram $program)
    {
        if (!auth()->user()->hasRole('super_admin')) {
            abort_unless($program->head_id === auth()->id(), 403);
        }

        $spec = $program->programSpecification;
        abort_if(!$spec, 422, 'No specification exists for this program.');
        abort_if(!in_array($spec->status, ['draft', 'rejected']), 422, 'Only draft specifications can be submitted.');

        $spec->update(['status' => 'under_review', 'submitted_at' => now()]);

        return back()->with('success', 'Specification submitted for review and approval.');
    }

    /**
     * Show the print-friendly preview of Form 13.
     */
    public function preview(AcademicProgram $program)
    {
        if (!auth()->user()->hasRole('super_admin')) {
            abort_unless($program->head_id === auth()->id(), 403);
        }

        $program->load(['department.faculty.university']);

        $spec = $program->programSpecification;
        abort_if(!$spec, 404, 'No specification has been created for this program yet.');

        $courses = Course::where('department_id', $program->department_id)
            ->with(['content', 'doctors'])
            ->get();

        return view('department-head.specifications.preview', compact('program', 'spec', 'courses'));
    }

    /**
     * Filter and clean ILO items (code + description pairs).
     */
    private function processIloItems(array $items): array
    {
        return array_values(array_filter($items, function ($item) {
            return !empty($item['description'] ?? '');
        }));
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
