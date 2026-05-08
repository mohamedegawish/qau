@extends('layouts.admin')

@section('page_title', 'Annual Faculty Reports')

@section('dashboard_content')
<div style="font-family:'Inter',system-ui,sans-serif;">

    {{-- Header --}}
    <div style="background:white;border-radius:16px;border:1px solid #e2e8f0;padding:24px 28px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;">
        <div>
            <h2 style="margin:0;font-size:22px;font-weight:800;color:#0f172a;">Annual Faculty Reports</h2>
            <p style="margin:5px 0 0;color:#64748b;font-size:14px;">Annual Report for Faculty Member</p>
        </div>
        <div style="background:#eef2ff;color:#4f46e5;padding:12px 20px;border-radius:10px;font-size:14px;font-weight:700;">
            Total: {{ $reports->total() }} reports
        </div>
    </div>

    {{-- Filters --}}
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:18px 24px;margin-bottom:20px;">
        <form method="GET" style="display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end;">
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label style="font-size:12px;font-weight:700;color:#64748b;">STATUS</label>
                <select name="status" style="padding:9px 14px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;min-width:130px;">
                    <option value="">All Statuses</option>
                    <option value="draft"     {{ request('status')==='draft'     ?'selected':'' }}>Draft</option>
                    <option value="submitted" {{ request('status')==='submitted' ?'selected':'' }}>Submitted</option>
                    <option value="approved"  {{ request('status')==='approved'  ?'selected':'' }}>Approved</option>
                </select>
            </div>
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label style="font-size:12px;font-weight:700;color:#64748b;">DEPARTMENT</label>
                <select name="department_id" style="padding:9px 14px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;min-width:160px;">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ request('department_id')==$dept->id?'selected':'' }}>{{ $dept->getTranslation('name','en') }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;flex-direction:column;gap:6px;">
                <label style="font-size:12px;font-weight:700;color:#64748b;">ACADEMIC YEAR</label>
                <select name="academic_year" style="padding:9px 14px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;min-width:140px;">
                    <option value="">All Years</option>
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ request('academic_year')===$y?'selected':'' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" style="padding:9px 20px;background:#4f46e5;color:white;border:none;border-radius:8px;font-weight:700;font-size:14px;cursor:pointer;display:flex;align-items:center;gap:6px;">
                <i data-lucide="search" style="width:14px;height:14px;"></i> Search
            </button>
            @if(request()->hasAny(['status','department_id','academic_year']))
            <a href="{{ route('admin.annual-reports.index') }}" style="padding:9px 16px;background:#f1f5f9;color:#64748b;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc;">
                    <th style="padding:14px 18px;text-align:left;font-size:12px;font-weight:700;color:#64748b;border-bottom:1px solid #e2e8f0;">#</th>
                    <th style="padding:14px 18px;text-align:left;font-size:12px;font-weight:700;color:#64748b;border-bottom:1px solid #e2e8f0;">Faculty Member</th>
                    <th style="padding:14px 18px;text-align:left;font-size:12px;font-weight:700;color:#64748b;border-bottom:1px solid #e2e8f0;">Department</th>
                    <th style="padding:14px 18px;text-align:left;font-size:12px;font-weight:700;color:#64748b;border-bottom:1px solid #e2e8f0;">Academic Year</th>
                    <th style="padding:14px 18px;text-align:center;font-size:12px;font-weight:700;color:#64748b;border-bottom:1px solid #e2e8f0;">Status</th>
                    <th style="padding:14px 18px;text-align:center;font-size:12px;font-weight:700;color:#64748b;border-bottom:1px solid #e2e8f0;">Last Updated</th>
                    <th style="padding:14px 18px;text-align:center;font-size:12px;font-weight:700;color:#64748b;border-bottom:1px solid #e2e8f0;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $rpt)
                <tr style="border-bottom:1px solid #f1f5f9;" onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background='white'">
                    <td style="padding:14px 18px;color:#94a3b8;font-size:13px;">{{ $rpt->id }}</td>
                    <td style="padding:14px 18px;">
                        <div style="font-weight:700;color:#0f172a;font-size:14px;">{{ $rpt->user->name }}</div>
                        <div style="font-size:12px;color:#64748b;">{{ $rpt->user->email }}</div>
                    </td>
                    <td style="padding:14px 18px;font-size:13px;color:#334155;">{{ $rpt->user->department ? $rpt->user->department->getTranslation('name','en') : '—' }}</td>
                    <td style="padding:14px 18px;font-size:14px;font-weight:600;color:#1e293b;">{{ $rpt->academic_year }}</td>
                    <td style="padding:14px 18px;text-align:center;">
                        <span style="padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;background:{{ $rpt->status_color }}20;color:{{ $rpt->status_color }};">
                            {{ $rpt->status_label }}
                        </span>
                    </td>
                    <td style="padding:14px 18px;text-align:center;font-size:12px;color:#64748b;">{{ $rpt->updated_at->format('Y/m/d') }}</td>
                    <td style="padding:14px 18px;text-align:center;">
                        <div style="display:flex;gap:8px;justify-content:center;">
                            <a href="{{ route('admin.annual-reports.show', $rpt) }}"
                               style="padding:6px 14px;background:#eef2ff;color:#4f46e5;border-radius:7px;font-size:12px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:5px;">
                                <i data-lucide="eye" style="width:13px;height:13px;"></i> View
                            </a>
                            <a href="{{ route('admin.annual-reports.pdf', $rpt) }}" target="_blank"
                               style="padding:6px 14px;background:#0f172a;color:white;border-radius:7px;font-size:12px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:5px;">
                                <i data-lucide="printer" style="width:13px;height:13px;"></i> PDF
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:48px;color:#94a3b8;font-size:15px;">
                        No reports found for the selected criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($reports->hasPages())
        <div style="padding:16px 24px;border-top:1px solid #f1f5f9;">
            {{ $reports->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
