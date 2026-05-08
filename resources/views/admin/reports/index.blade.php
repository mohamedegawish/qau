@extends('layouts.admin')

@section('dashboard_content')
<div style="margin-bottom: 24px;">
    <h2 style="margin: 0; font-size: 24px; color: #111827; font-weight: 700; display:flex;align-items:center;gap:8px;">
        <i data-lucide="bar-chart-2" style="width:22px;height:22px;"></i> Reports Center
    </h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">View and manage all reports and specifications — Form 13, Form 15, Course Specifications, and Course Reports.</p>
</div>

{{-- Stats Cards --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 24px;">
    <div style="background: white; padding: 18px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); border-left: 4px solid #4F46E5;">
        <div style="font-size: 28px; font-weight: 700; color: #4F46E5;">{{ $stats['program_specs'] }}</div>
        <div style="font-size: 12px; color: #6B7280; margin-top: 4px;">Program Specifications (Form 13)</div>
    </div>
    <div style="background: white; padding: 18px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); border-left: 4px solid #8B5CF6;">
        <div style="font-size: 28px; font-weight: 700; color: #8B5CF6;">{{ $stats['program_reports'] }}</div>
        <div style="font-size: 12px; color: #6B7280; margin-top: 4px;">Program Reports (Form 15)</div>
    </div>
    <div style="background: white; padding: 18px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); border-left: 4px solid #10B981;">
        <div style="font-size: 28px; font-weight: 700; color: #10B981;">{{ $stats['course_specs'] }}</div>
        <div style="font-size: 12px; color: #6B7280; margin-top: 4px;">Course Specifications</div>
    </div>
    <div style="background: white; padding: 18px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); border-left: 4px solid #F59E0B;">
        <div style="font-size: 28px; font-weight: 700; color: #F59E0B;">{{ $stats['course_reports'] }}</div>
        <div style="font-size: 12px; color: #6B7280; margin-top: 4px;">Course Reports</div>
    </div>
    <div style="background: white; padding: 18px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); border-left: 4px solid #059669;">
        <div style="font-size: 28px; font-weight: 700; color: #059669;">{{ $stats['approved_specs'] }}</div>
        <div style="font-size: 12px; color: #6B7280; margin-top: 4px;">Approved</div>
    </div>
    <div style="background: white; padding: 18px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); border-left: 4px solid #DC2626;">
        <div style="font-size: 28px; font-weight: 700; color: #DC2626;">{{ $stats['under_review_specs'] }}</div>
        <div style="font-size: 12px; color: #6B7280; margin-top: 4px;">Under Review</div>
    </div>
</div>

{{-- Filters --}}
<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); padding: 20px; margin-bottom: 24px;">
    <div style="font-weight: 600; color: #111827; margin-bottom: 14px; font-size: 15px; display:flex;align-items:center;gap:6px;">
        <i data-lucide="search" style="width:16px;height:16px;"></i> Filter Reports
    </div>
    <form method="GET" action="{{ route('admin.reports.index') }}">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; align-items: end;">
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px;">Program</label>
                <select name="program_id" style="width: 100%; padding: 8px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 13px; box-sizing: border-box; color: #000;">
                    <option value="">— All —</option>
                    @foreach($programs as $p)
                        <option value="{{ $p->id }}" {{ $programId == $p->id ? 'selected' : '' }}>
                            {{ $p->getTranslation('name', 'en') ?: $p->getTranslation('name', 'ar') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px;">Course</label>
                <select name="course_id" style="width: 100%; padding: 8px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 13px; box-sizing: border-box; color: #000;">
                    <option value="">— All —</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" {{ $courseId == $c->id ? 'selected' : '' }}>
                            {{ $c->getTranslation('name', 'en') ?: $c->getTranslation('name', 'ar') }} ({{ $c->code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px;">Status</label>
                <select name="status" style="width: 100%; padding: 8px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 13px; box-sizing: border-box; color: #000;">
                    <option value="">— All —</option>
                    <option value="draft"        {{ $status === 'draft'        ? 'selected' : '' }}>Draft</option>
                    <option value="under_review" {{ $status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                    <option value="approved"     {{ $status === 'approved'     ? 'selected' : '' }}>Approved</option>
                    <option value="rejected"     {{ $status === 'rejected'     ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px;">Academic Year</label>
                <select name="academic_year" style="width: 100%; padding: 8px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 13px; box-sizing: border-box; color: #000;">
                    <option value="">— All —</option>
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ $academicYear === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" style="background: #4F46E5; color: white; padding: 8px 20px; border-radius: 8px; border: none; font-size: 13px; font-weight: 600; cursor: pointer;">Search</button>
                <a href="{{ route('admin.reports.index') }}" style="background: #F3F4F6; color: #374151; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600;">Reset</a>
            </div>
        </div>
    </form>
</div>

{{-- Tabs --}}
@php
    $currentTab = request('tab', 'program_specs');
    $tabs = [
        'program_specs'   => ['label' => 'Program Specifications (Form 13)', 'icon' => 'clipboard-list', 'count' => $programSpecs->count()],
        'program_reports' => ['label' => 'Program Reports (Form 15)',        'icon' => 'bar-chart-2',   'count' => $programReports->count()],
        'course_specs'    => ['label' => 'Course Specifications',            'icon' => 'book',          'count' => $courseSpecs->count()],
        'course_reports'  => ['label' => 'Course Reports',                  'icon' => 'file-text',     'count' => $courseReports->count()],
    ];
@endphp
<div style="display: flex; gap: 4px; margin-bottom: 0; background: #F3F4F6; border-radius: 12px 12px 0 0; padding: 4px; overflow-x: auto;">
    @foreach($tabs as $key => $t)
        <a href="{{ route('admin.reports.index', array_merge(request()->except('tab'), ['tab' => $key])) }}"
           style="flex: 1; display:flex;align-items:center;justify-content:center;gap:4px;text-align: center; padding: 12px 8px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; white-space: nowrap; transition: all 0.2s;
                  {{ $currentTab === $key ? 'background: white; color: #4F46E5; box-shadow: 0 1px 3px rgba(0,0,0,0.1);' : 'color: #6B7280;' }}">
            <i data-lucide="{{ $t['icon'] }}" style="width:14px;height:14px;flex-shrink:0;"></i>
            {{ $t['label'] }}
            <span style="background: {{ $currentTab === $key ? '#EEF2FF' : '#E5E7EB' }}; padding: 1px 8px; border-radius: 9999px; font-size: 11px; margin-left: 4px;">{{ $t['count'] }}</span>
        </a>
    @endforeach
</div>

{{-- Tab Content --}}
<div style="background: white; border-radius: 0 0 12px 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden;">

    {{-- Program Specifications (Form 13) --}}
    @if($currentTab === 'program_specs')
    <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
        <span style="font-weight: 600; color: #111827; display:flex;align-items:center;gap:6px;">
            <i data-lucide="clipboard-list" style="width:16px;height:16px;"></i> Program Specifications (Form 13)
        </span>
        <a href="{{ route('admin.reports.export', ['type' => 'program_specs']) }}" style="display:flex;align-items:center;gap:4px;background: #10B981; color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">
            <i data-lucide="download" style="width:12px;height:12px;"></i> Export CSV
        </a>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
            <thead>
                <tr style="background: #F9FAFB; text-align: left;">
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">#</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">Program</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">Department</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600; text-align: center;">Status</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600; text-align: center;">Submitted</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programSpecs as $ps)
                <tr style="border-bottom: 1px solid #F3F4F6;">
                    <td style="padding: 12px 14px; font-size: 13px; color: #374151;">{{ $ps->id }}</td>
                    <td style="padding: 12px 14px; font-size: 13px; font-weight: 600; color: #111827;">{{ $ps->academicProgram->getTranslation('name', 'en') ?: $ps->academicProgram->getTranslation('name', 'ar') ?? '—' }}</td>
                    <td style="padding: 12px 14px; font-size: 13px; color: #6B7280;">{{ $ps->academicProgram->department->getTranslation('name', 'en') ?: $ps->academicProgram->department->getTranslation('name', 'ar') ?? '—' }}</td>
                    <td style="padding: 12px 14px; text-align: center;">
                        @include('admin.reports._status_badge', ['status' => $ps->status])
                    </td>
                    <td style="padding: 12px 14px; text-align: center; font-size: 12px; color: #6B7280;">{{ $ps->submitted_at?->format('Y-m-d') ?? '—' }}</td>
                    <td style="padding: 12px 14px; text-align: center;">
                        <div style="display: flex; gap: 4px; justify-content: center;">
                            <a href="{{ route('admin.approvals.show', $ps) }}" style="background: #EEF2FF; color: #4F46E5; padding: 4px 10px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 600;">Preview</a>
                            <a href="{{ route('admin.reports.pdf.program-spec', $ps) }}" 
                               style="background: #4F46E5; color: white; padding: 4px 10px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                                <i data-lucide="file-down" style="width:12px;height:12px;"></i> Official PDF
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="padding: 40px; text-align: center; color: #9CA3AF;">No results found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    {{-- Program Reports (Form 15) --}}
    @if($currentTab === 'program_reports')
    <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
        <span style="font-weight: 600; color: #111827; display:flex;align-items:center;gap:6px;">
            <i data-lucide="bar-chart-2" style="width:16px;height:16px;"></i> Program Reports (Form 15)
        </span>
        <a href="{{ route('admin.reports.export', ['type' => 'program_reports']) }}" style="display:flex;align-items:center;gap:4px;background: #10B981; color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">
            <i data-lucide="download" style="width:12px;height:12px;"></i> Export CSV
        </a>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 500px;">
            <thead>
                <tr style="background: #F9FAFB; text-align: left;">
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">#</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">Program</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">Academic Year</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600; text-align: center;">Status</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programReports as $pr)
                <tr style="border-bottom: 1px solid #F3F4F6;">
                    <td style="padding: 12px 14px; font-size: 13px;">{{ $pr->id }}</td>
                    <td style="padding: 12px 14px; font-size: 13px; font-weight: 600; color: #111827;">{{ $pr->academicProgram->getTranslation('name', 'en') ?: $pr->academicProgram->getTranslation('name', 'ar') ?? '—' }}</td>
                    <td style="padding: 12px 14px; font-size: 13px; color: #6B7280;">{{ $pr->academic_year ?? '—' }}</td>
                    <td style="padding: 12px 14px; text-align: center;">@include('admin.reports._status_badge', ['status' => $pr->status])</td>
                    <td style="padding: 12px 14px; text-align: center;">
                        <a href="{{ route('admin.reports.pdf.program-report', $pr) }}" 
                           style="background: #4F46E5; color: white; padding: 4px 10px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                            <i data-lucide="file-down" style="width:12px;height:12px;"></i> Official PDF
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding: 40px; text-align: center; color: #9CA3AF;">No results found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    {{-- Course Specifications --}}
    @if($currentTab === 'course_specs')
    <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
        <span style="font-weight: 600; color: #111827; display:flex;align-items:center;gap:6px;">
            <i data-lucide="book" style="width:16px;height:16px;"></i> Course Specifications
        </span>
        <a href="{{ route('admin.reports.export', ['type' => 'course_specs']) }}" style="display:flex;align-items:center;gap:4px;background: #10B981; color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">
            <i data-lucide="download" style="width:12px;height:12px;"></i> Export CSV
        </a>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 480px;">
            <thead>
                <tr style="background: #F9FAFB; text-align: left;">
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">#</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">Course</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">Code</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600; text-align: center;">Status</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courseSpecs as $cs)
                <tr style="border-bottom: 1px solid #F3F4F6;">
                    <td style="padding: 12px 14px; font-size: 13px;">{{ $cs->id }}</td>
                    <td style="padding: 12px 14px; font-size: 13px; font-weight: 600; color: #111827;">{{ $cs->course->getTranslation('name', 'en') ?: $cs->course->getTranslation('name', 'ar') ?? '—' }}</td>
                    <td style="padding: 12px 14px; font-family: monospace; font-size: 13px;">{{ $cs->course->code ?? '—' }}</td>
                    <td style="padding: 12px 14px; text-align: center;">@include('admin.reports._status_badge', ['status' => $cs->status])</td>
                    <td style="padding: 12px 14px; text-align: center;">
                        <a href="{{ route('admin.reports.pdf.course-spec', $cs) }}" 
                           style="background: #4F46E5; color: white; padding: 5px 12px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                            <i data-lucide="file-down" style="width:12px;height:12px;"></i> Official PDF
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding: 40px; text-align: center; color: #9CA3AF;">No results found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    {{-- Course Reports --}}
    @if($currentTab === 'course_reports')
    <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; gap: 6px;">
        <i data-lucide="file-text" style="width:16px;height:16px;"></i>
        <span style="font-weight: 600; color: #111827;">Course Reports</span>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 480px;">
            <thead>
                <tr style="background: #F9FAFB; text-align: left;">
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">#</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">Course</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600;">Year</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600; text-align: center;">Status</th>
                    <th style="padding: 10px 14px; font-size: 12px; color: #6B7280; font-weight: 600; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courseReports as $cr)
                <tr style="border-bottom: 1px solid #F3F4F6;">
                    <td style="padding: 12px 14px; font-size: 13px;">{{ $cr->id }}</td>
                    <td style="padding: 12px 14px; font-size: 13px; font-weight: 600; color: #111827;">{{ $cr->course->getTranslation('name', 'en') ?: $cr->course->getTranslation('name', 'ar') ?? '—' }}</td>
                    <td style="padding: 12px 14px; font-size: 13px; color: #6B7280;">{{ $cr->academic_year ?? '—' }}</td>
                    <td style="padding: 12px 14px; text-align: center;">@include('admin.reports._status_badge', ['status' => $cr->status])</td>
                    <td style="padding: 12px 14px; text-align: center;">
                        <a href="{{ route('admin.reports.pdf.course-report', $cr) }}" style="background: #FEF3C7; color: #92400E; padding: 4px 10px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 600;">PDF</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding: 40px; text-align: center; color: #9CA3AF;">No results found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
