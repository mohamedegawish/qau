<?php

namespace App\Services;

use App\Models\CourseReport;
use App\Models\CourseSpecification;
use App\Models\ProgramReport;
use App\Models\ProgramSpecification;
use App\Models\AnnualFacultyPlan;
use App\Models\AnnualFacultyReport;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfGeneratorService
{
    /**
     * Generate Program Specification (Form 13) PDF.
     */
    public static function programSpecification(ProgramSpecification $spec)
    {
        $program    = $spec->academicProgram;
        $department = $program->department ?? null;
        $faculty    = $department?->faculty ?? null;
        $university = $faculty?->university ?? null;

        $data = [
            'spec'       => $spec,
            'program'    => $program,
            'department' => $department,
            'faculty'    => $faculty,
            'university' => $university,
            'title'      => 'Form (13) - Program Specification',
        ];

        return Pdf::loadView('pdf.program-specification', $data)
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', true);
    }

    /**
     * Generate Program Report (Form 15) PDF.
     */
    public static function programReport(ProgramReport $report)
    {
        $program    = $report->academicProgram;
        $department = $program->department ?? null;
        $faculty    = $department?->faculty ?? null;
        $university = $faculty?->university ?? null;

        $data = [
            'report'     => $report,
            'program'    => $program,
            'department' => $department,
            'faculty'    => $faculty,
            'university' => $university,
            'title'      => 'Form (15) - Annual Program Report',
        ];

        return Pdf::loadView('pdf.program-report', $data)
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', true);
    }

    /**
     * Generate Official Program Specification (Form 13) PDF.
     */
    public static function officialProgramSpecification(ProgramSpecification $spec)
    {
        $program    = $spec->academicProgram;
        $department = $program->department ?? null;
        $faculty    = $department?->faculty ?? null;
        $university = $faculty?->university ?? null;

        $data = [
            'spec'       => $spec,
            'program'    => $program,
            'department' => $department,
            'faculty'    => $faculty,
            'university' => $university,
            'title'      => 'Form (13) - Program Specification',
        ];

        return Pdf::loadView('admin.reports.program-specification-pdf', $data)
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', true);
    }

    /**
     * Generate Official Program Report (Form 15) PDF.
     */
    public static function officialProgramReport(ProgramReport $report)
    {
        $program    = $report->academicProgram;
        $department = $program->department ?? null;
        $faculty    = $department?->faculty ?? null;
        $university = $faculty?->university ?? null;

        $data = [
            'report'     => $report,
            'program'    => $program,
            'department' => $department,
            'faculty'    => $faculty,
            'university' => $university,
            'title'      => 'Form (15) - Annual Program Report',
        ];

        return Pdf::loadView('admin.reports.program-report-pdf', $data)
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', true);
    }

    /**
     * Generate Course Specification PDF.
     */
    public static function courseSpecification(CourseSpecification $spec)
    {
        $course     = $spec->course;
        $department = $course?->department ?? null;
        $faculty    = $department?->faculty ?? null;
        $university = $faculty?->university ?? null;

        $department?->loadMissing('head');
        $course?->loadMissing('department.head');

        $data = [
            'spec'       => $spec,
            'course'     => $course,
            'department' => $department,
            'faculty'    => $faculty,
            'university' => $university,
            'title'      => 'Course Specification',
        ];

        return Pdf::loadView('doctor.specifications.pdf', $data)
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', true);
    }

    /**
     * Generate Official Course Specification (Form 12) PDF.
     */
    public static function officialCourseSpecification(CourseSpecification $spec)
    {
        $course     = $spec->course;
        $department = $course?->department ?? null;
        $faculty    = $department?->faculty ?? null;
        $university = $faculty?->university ?? null;

        $department?->loadMissing('head');
        $course?->loadMissing('department.head');

        $data = [
            'spec'       => $spec,
            'course'     => $course,
            'department' => $department,
            'faculty'    => $faculty,
            'university' => $university,
            'title'      => 'Form (12) - Course Specification',
        ];

        return Pdf::loadView('admin.reports.course-specification-pdf', $data)
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', true);
    }

    /**
     * Generate Course Report PDF.
     */
    public static function courseReport(CourseReport $report)
    {
        $course     = $report->course;
        $department = $course->department ?? null;
        $faculty    = $department?->faculty ?? null;
        $university = $faculty?->university ?? null;

        $data = [
            'report'     => $report,
            'course'     => $course,
            'department' => $department,
            'faculty'    => $faculty,
            'university' => $university,
            'title'      => 'Course Report',
        ];

        return Pdf::loadView('pdf.course-report', $data)
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', true);
    }

    /**
     * Generate Annual Faculty Report PDF.
     */
    public static function annualFacultyReport(AnnualFacultyReport $report)
    {
        $report->loadMissing('user.department.faculty.university');
        $user       = $report->user;
        $department = $user?->department ?? null;
        $faculty    = $department?->faculty ?? null;
        $university = $faculty?->university ?? null;

        return Pdf::loadView('pdf.annual-faculty-report', [
            'report'     => $report,
            'user'       => $user,
            'department' => $department,
            'faculty'    => $faculty,
            'university' => $university,
            'title'      => 'التقرير السنوي لعضو هيئة التدريس — ' . $report->academic_year,
        ])
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', true)
            ->setOption('isHtml5ParserEnabled', true);
    }

    /**
     * Generate Annual Faculty Plan PDF.
     */
    public static function annualFacultyPlan(AnnualFacultyPlan $plan)
    {
        $user       = $plan->user;
        $department = $user?->department ?? null;
        $faculty    = $department?->faculty ?? null;
        $university = $faculty?->university ?? null;

        $data = [
            'plan'       => $plan,
            'user'       => $user,
            'department' => $department,
            'faculty'    => $faculty,
            'university' => $university,
            'title'      => 'Annual Academic Plan for Faculty Member',
        ];

        return Pdf::loadView('pdf.annual-plan', $data)
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', true);
    }
}
