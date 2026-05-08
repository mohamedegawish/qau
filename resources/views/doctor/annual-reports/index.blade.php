@extends(Auth::user()->hasRole('department_head') ? 'layouts.department-head' : 'layouts.doctor')

@php
    $rtePrefix = Auth::user()->hasRole('department_head') ? 'dh.my-annual-report' : 'doctor.annual-reports';
@endphp

@section('page_title', 'Annual Faculty Reports')

@section(Auth::user()->hasRole('department_head') ? 'dh_content' : 'doctor_content')
<div style="max-width:960px;margin:0 auto;font-family:'Inter',system-ui,sans-serif;">

    {{-- Header --}}
    <div style="background:white;border-radius:16px;border:1px solid #e2e8f0;padding:24px 32px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;">
        <div>
            <h2 style="margin:0;font-size:22px;font-weight:800;color:#0f172a;">Annual Faculty Report</h2>
            <p style="margin:6px 0 0;color:#64748b;font-size:14px;">Annual Report for Faculty Member</p>
        </div>
        <a href="{{ route($rtePrefix.'.create') }}"
           style="padding:12px 24px;background:#4f46e5;color:white;border-radius:10px;font-weight:700;font-size:14px;text-decoration:none;display:flex;align-items:center;gap:8px;">
            <i data-lucide="plus" style="width:16px;height:16px;"></i>
            New Report
        </a>
    </div>

    @if(session('success'))
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:14px;font-weight:600;">
            {{ session('success') }}
        </div>
    @endif

    @if($reports->isEmpty())
        <div style="background:white;border-radius:16px;border:1px solid #e2e8f0;padding:60px;text-align:center;">
            <i data-lucide="file-text" style="width:48px;height:48px;color:#cbd5e1;margin-bottom:16px;display:block;margin-left:auto;margin-right:auto;"></i>
            <p style="color:#94a3b8;font-size:16px;margin:0;">No annual reports yet.</p>
            <a href="{{ route($rtePrefix.'.create') }}"
               style="margin-top:16px;display:inline-block;padding:10px 20px;background:#4f46e5;color:white;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;">
                Create First Report
            </a>
        </div>
    @else
        <div style="display:grid;gap:16px;">
            @foreach($reports as $report)
            <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:20px 24px;display:flex;justify-content:space-between;align-items:center;">
                <div style="display:flex;align-items:center;gap:16px;">
                    <div style="width:48px;height:48px;background:#eef2ff;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i data-lucide="file-text" style="width:22px;height:22px;color:#4f46e5;"></i>
                    </div>
                    <div>
                        <div style="font-size:16px;font-weight:700;color:#0f172a;">
                            Academic Year: {{ $report->academic_year }}
                        </div>
                        <div style="font-size:13px;color:#64748b;margin-top:3px;">
                            @if($report->report_number) Report No: {{ $report->report_number }} &bull; @endif
                            Last updated: {{ $report->updated_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;">
                    <span style="padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;background:{{ $report->status_color }}20;color:{{ $report->status_color }};">
                        {{ $report->status_label }}
                    </span>
                    <a href="{{ route($rtePrefix.'.show', $report) }}"
                       style="padding:8px 16px;background:#f1f5f9;color:#334155;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:6px;">
                        <i data-lucide="edit-3" style="width:14px;height:14px;"></i>
                        Edit
                    </a>
                    <a href="{{ route($rtePrefix.'.pdf', $report) }}" target="_blank"
                       style="padding:8px 16px;background:#0f172a;color:white;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:6px;">
                        <i data-lucide="printer" style="width:14px;height:14px;"></i>
                        Print PDF
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
