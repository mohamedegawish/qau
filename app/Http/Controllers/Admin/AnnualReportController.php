<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnnualFacultyReport;
use App\Models\Department;
use App\Services\PdfGeneratorService;
use Illuminate\Http\Request;

class AnnualReportController extends Controller
{
    public function index(Request $request)
    {
        $query = AnnualFacultyReport::with(['user.department'])
            ->orderBy('academic_year', 'desc')
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('department_id')) {
            $query->whereHas('user', fn($q) => $q->where('department_id', $request->department_id));
        }
        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        $reports     = $query->paginate(20)->withQueryString();
        $departments = Department::orderBy('name')->get();
        $years       = AnnualFacultyReport::distinct()->pluck('academic_year')->sortDesc();

        return view('admin.annual-reports.index', compact('reports', 'departments', 'years'));
    }

    public function show(AnnualFacultyReport $annualReport)
    {
        $annualReport->load('user.department.faculty.university');

        return view('admin.annual-reports.show', compact('annualReport'));
    }

    public function pdf(AnnualFacultyReport $annualReport)
    {
        $annualReport->load('user.department.faculty.university');

        return PdfGeneratorService::annualFacultyReport($annualReport)
            ->stream('Annual_Report_' . $annualReport->user->name . '_' . $annualReport->academic_year . '.pdf', ['Attachment' => false]);
    }
}
