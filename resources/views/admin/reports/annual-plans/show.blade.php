@extends('layouts.admin')

@section('page_title', 'Annual Plan — ' . $plan->user->name)

@section('dashboard_content')
@php
    $user = $plan->user;
    $dept = $user?->department;
    $fac  = $dept?->faculty;
    $univ = $fac?->university;
@endphp
<div style="max-width:960px;margin:0 auto;font-family:'Inter',system-ui,sans-serif;">

    {{-- Header --}}
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
        <a href="{{ route('admin.reports.annual-plans') }}"
           style="padding:8px 16px;background:#f1f5f9;color:#334155;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:6px;">
            <i data-lucide="arrow-left" style="width:14px;height:14px;"></i> Back
        </a>
        <div style="flex:1;">
            <h2 style="margin:0;font-size:20px;font-weight:800;color:#0f172a;">Annual Plan — {{ $plan->user->name }}</h2>
            <p style="margin:3px 0 0;color:#64748b;font-size:13px;">Academic Year: {{ $plan->academic_year }}</p>
        </div>
        <a href="{{ route('admin.reports.pdf.annual-plan', $plan) }}" target="_blank"
           style="padding:10px 20px;background:#1e293b;color:white;border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:8px;">
            <i data-lucide="printer" style="width:16px;height:16px;"></i> Print PDF
        </a>
    </div>

    {{-- Basic Info --}}
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
            <i data-lucide="user" style="width:16px;height:16px;color:#4f46e5;"></i> Basic Information
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;">
            @foreach([
                ['University',    $univ ? $univ->getTranslation('name','en') : 'Delta University'],
                ['Faculty',       $fac ? $fac->getTranslation('name','en') : '—'],
                ['Department',    $dept ? $dept->getTranslation('name','en') : '—'],
                ['Name',          $user?->name ?? '—'],
                ['Academic Year', $plan->academic_year],
                ['Status',        $plan->status_label],
            ] as [$lbl, $val])
            <div style="background:#f8fafc;border-radius:8px;padding:12px 14px;">
                <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:4px;">{{ $lbl }}</div>
                <div style="font-size:14px;font-weight:600;color:#0f172a;">{{ $val }}</div>
            </div>
            @endforeach
        </div>
        @if($plan->approved_at)
        <div style="margin-top:14px;padding:12px 16px;background:#d1fae5;border-radius:8px;font-size:13px;color:#065f46;">
            <strong>Approved</strong> by {{ $plan->approver?->name ?? '—' }} on {{ $plan->approved_at->format('M d, Y') }}
        </div>
        @endif
        @if($plan->status === 'rejected' && $plan->rejection_reason)
        <div style="margin-top:14px;padding:12px 16px;background:#fee2e2;border-radius:8px;font-size:13px;color:#991b1b;">
            <strong>Rejection Note:</strong> {{ $plan->rejection_reason }}
        </div>
        @endif
    </div>

    {{-- Section 1: Teaching --}}
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
            <i data-lucide="book-open" style="width:16px;height:16px;color:#4f46e5;"></i> First: Teaching
        </div>

        <div style="font-weight:700;color:#334155;font-size:13px;margin-bottom:8px;">A. Courses to Be Taught</div>
        @if(count($plan->courses_to_teach ?? []))
        <table style="width:100%;border-collapse:collapse;margin-bottom:16px;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Course Name</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:140px;">Code</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:160px;">Semester / Level</th>
            </tr></thead>
            <tbody>
                @foreach($plan->courses_to_teach as $i => $c)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $c['name'] ?? '' }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;">{{ $c['code'] ?? '' }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $c['semester'] ?? '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:#94a3b8;font-style:italic;font-size:13px;margin-bottom:16px;">No courses listed.</p>
        @endif

        <div style="font-weight:700;color:#334155;font-size:13px;margin-bottom:8px;">B. Courses to Be Developed</div>
        @if(count($plan->courses_to_develop ?? []))
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Course</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Development Areas</th>
            </tr></thead>
            <tbody>
                @foreach($plan->courses_to_develop as $i => $d)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $d['name'] ?? '' }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $d['development_areas'] ?? '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:#94a3b8;font-style:italic;font-size:13px;">No development plans listed.</p>
        @endif
    </div>

    {{-- Section 2: Research --}}
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
            <i data-lucide="flask-conical" style="width:16px;height:16px;color:#4f46e5;"></i> Second: Scientific Research & Intellectual Contributions
        </div>
        <div style="font-weight:700;color:#334155;font-size:13px;margin-bottom:8px;">A. Planned Research</div>
        @if(count($plan->planned_research ?? []))
        <table style="width:100%;border-collapse:collapse;margin-bottom:16px;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Research Title</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:200px;">Expected Timeline</th>
            </tr></thead>
            <tbody>
                @foreach($plan->planned_research as $i => $r)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $r['title'] ?? '' }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $r['timeline'] ?? '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:#94a3b8;font-style:italic;font-size:13px;margin-bottom:16px;">No planned research listed.</p>
        @endif

        <div style="font-weight:700;color:#334155;font-size:13px;margin-bottom:8px;">B. Research Funding</div>
        @if(count($plan->research_funding ?? []))
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Project Name</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:160px;">Source</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:160px;">Amount & Status</th>
            </tr></thead>
            <tbody>
                @foreach($plan->research_funding as $i => $f)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $f['project'] ?? '' }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $f['source'] ?? '' }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $f['amount'] ?? '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:#94a3b8;font-style:italic;font-size:13px;">No research funding listed.</p>
        @endif
    </div>

    {{-- Section 3: Service --}}
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
            <i data-lucide="building-2" style="width:16px;height:16px;color:#4f46e5;"></i> Third: University & Community Service
        </div>
        <div style="font-weight:700;color:#334155;font-size:13px;margin-bottom:8px;">University Service</div>
        @if(count($plan->university_activities ?? []))
        <table style="width:100%;border-collapse:collapse;margin-bottom:16px;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Activity / Committee</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:200px;">Role</th>
            </tr></thead>
            <tbody>
                @foreach($plan->university_activities as $i => $u)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $u['activity'] ?? '' }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $u['role'] ?? '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:#94a3b8;font-style:italic;font-size:13px;margin-bottom:16px;">No university activities listed.</p>
        @endif

        <div style="font-weight:700;color:#334155;font-size:13px;margin-bottom:8px;">Community Service</div>
        @if(count($plan->community_consultations ?? []))
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Title / Activity</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:200px;">Scope / Audience</th>
            </tr></thead>
            <tbody>
                @foreach($plan->community_consultations as $i => $cc)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $cc['title'] ?? '' }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $cc['scope'] ?? '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:#94a3b8;font-style:italic;font-size:13px;">No community service listed.</p>
        @endif
    </div>

    {{-- Section 4: Development --}}
    @if(count($plan->teaching_development ?? []) || $plan->other_capacity_details)
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
            <i data-lucide="trending-up" style="width:16px;height:16px;color:#4f46e5;"></i> Fourth: Performance & Capacity Development
        </div>
        @if(count($plan->teaching_development ?? []))
        <table style="width:100%;border-collapse:collapse;margin-bottom:16px;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Development Area / Course</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:200px;">Method / Workshop</th>
            </tr></thead>
            <tbody>
                @foreach($plan->teaching_development as $i => $td)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $td['area'] ?? '' }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $td['method'] ?? '' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @if($plan->other_capacity_details)
        <div style="background:#f8fafc;padding:14px;border-radius:8px;font-size:14px;color:#334155;">
            {!! nl2br(e($plan->other_capacity_details)) !!}
        </div>
        @endif
    </div>
    @endif

</div>
@endsection
