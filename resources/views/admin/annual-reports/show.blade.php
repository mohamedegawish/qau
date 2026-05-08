@extends('layouts.admin')

@section('page_title', 'Annual Report — ' . $annualReport->user->name)

@section('dashboard_content')
<div style="max-width:960px;margin:0 auto;font-family:'Inter',system-ui,sans-serif;">

    {{-- Back + Header --}}
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
        <a href="{{ route('admin.annual-reports.index') }}"
           style="padding:8px 16px;background:#f1f5f9;color:#334155;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:6px;">
            <i data-lucide="arrow-left" style="width:14px;height:14px;"></i> Back
        </a>
        <div style="flex:1;">
            <h2 style="margin:0;font-size:20px;font-weight:800;color:#0f172a;">
                Annual Report — {{ $annualReport->user->name }}
            </h2>
            <p style="margin:3px 0 0;color:#64748b;font-size:13px;">Academic Year: {{ $annualReport->academic_year }}</p>
        </div>
        <a href="{{ route('admin.annual-reports.pdf', $annualReport) }}" target="_blank"
           style="padding:10px 20px;background:#1e293b;color:white;border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:8px;">
            <i data-lucide="printer" style="width:16px;height:16px;"></i>
            Print PDF
        </a>
    </div>

    {{-- Basic Info Card --}}
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
            <i data-lucide="user" style="width:16px;height:16px;color:#4f46e5;"></i> Basic Information
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;">
            @php
                $dept = $annualReport->user->department;
                $fac  = $dept?->faculty;
                $univ = $fac?->university;
            @endphp
            @foreach([
                ['University',     $univ ? $univ->getTranslation('name', 'en') : 'Delta University'],
                ['Faculty',        $fac ? $fac->getTranslation('name', 'en') : '—'],
                ['Department',     $dept ? $dept->getTranslation('name', 'en') : '—'],
                ['Name',           $annualReport->user->name],
                ['Academic Year',  $annualReport->academic_year],
                ['Status',         $annualReport->status_label],
            ] as [$label, $val])
            <div style="background:#f8fafc;border-radius:8px;padding:12px 14px;">
                <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:4px;">{{ $label }}</div>
                <div style="font-size:14px;font-weight:600;color:#0f172a;">{{ $val }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Section 1: Teaching --}}
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:16px;display:flex;align-items:center;gap:8px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;">
            <i data-lucide="book-open" style="width:16px;height:16px;color:#4f46e5;"></i> Section 1: Teaching Participation (Undergraduate)
        </div>
        @if(count($annualReport->undergraduate_courses ?? []))
        <table style="width:100%;border-collapse:collapse;margin-bottom:16px;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:9px 12px;text-align:left;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:9px 12px;text-align:left;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Course Name</th>
                <th style="padding:9px 12px;text-align:left;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:130px;">Course Code</th>
            </tr></thead>
            <tbody>
                @foreach($annualReport->undergraduate_courses as $i => $c)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $c['name'] }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;">{{ $c['code'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        <div style="display:grid;grid-template-columns:1fr auto;gap:1px;background:#e2e8f0;border-radius:8px;overflow:hidden;margin-top:8px;">
            @foreach([
                ['Did the faculty member submit a course description?',          $annualReport->described_courses],
                ['Did the faculty member submit a course report?',               $annualReport->submitted_course_reports],
                ['Did the faculty member convert any course to e-learning?',     $annualReport->converted_to_elearning],
                ['Did the faculty member submit their annual plan?',             $annualReport->submitted_annual_plan],
                ['Does the faculty member have an online CV?',                   $annualReport->has_cv_online],
            ] as [$q, $a])
            <div style="background:white;padding:10px 14px;font-size:13px;color:#334155;">{{ $q }}</div>
            <div style="background:white;padding:10px 14px;font-size:13px;font-weight:700;color:{{ $a ? '#15803d' : '#b91c1c' }};text-align:center;min-width:60px;">
                {{ $a ? 'Yes' : 'No' }}
            </div>
            @endforeach
        </div>
    </div>

    {{-- Section 2: Postgraduate --}}
    @if(count($annualReport->postgraduate_courses ?? []))
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:16px;display:flex;align-items:center;gap:8px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;">
            <i data-lucide="graduation-cap" style="width:16px;height:16px;color:#4f46e5;"></i> Section 2: Postgraduate Teaching
        </div>
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:9px 12px;text-align:left;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:9px 12px;text-align:left;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Course Name</th>
                <th style="padding:9px 12px;text-align:left;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:130px;">Course Code</th>
            </tr></thead>
            <tbody>
                @foreach($annualReport->postgraduate_courses as $i => $c)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $c['name'] }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;">{{ $c['code'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- Section 3: Scientific Production --}}
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:16px;display:flex;align-items:center;gap:8px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;">
            <i data-lucide="flask-conical" style="width:16px;height:16px;color:#4f46e5;"></i> Section 3: Scientific Production & Intellectual Contributions
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px;">
            @foreach([
                ['Published / Accepted Research',    $annualReport->published_research_count],
                ['Authored Books',                   $annualReport->authored_books_count],
                ['Translated Books',                 $annualReport->translated_books_count],
                ['Supervised Theses',                $annualReport->supervised_theses_count],
                ['Research Projects',                $annualReport->research_projects_count],
                ['Seminars & Workshops',             $annualReport->seminars_count],
                ['Conferences',                      $annualReport->conferences_count],
            ] as [$lbl, $val])
            <div style="background:#f8fafc;border-radius:10px;padding:14px;text-align:center;border:1px solid #e2e8f0;">
                <div style="font-size:28px;font-weight:800;color:#4f46e5;">{{ $val }}</div>
                <div style="font-size:11px;color:#64748b;margin-top:4px;font-weight:600;">{{ $lbl }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Section 4: University Development & Community Service --}}
    @if(count($annualReport->university_committees ?? []) || count($annualReport->community_activities ?? []))
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
            <i data-lucide="building-2" style="width:16px;height:16px;color:#4f46e5;"></i> Section 4: University Development & Community Service
        </div>
        @if(count($annualReport->university_committees ?? []))
        <div style="font-weight:700;color:#334155;font-size:13px;margin-bottom:8px;">A. Committees & Projects</div>
        <table style="width:100%;border-collapse:collapse;margin-bottom:16px;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Committee / Project</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:180px;">Entity</th>
            </tr></thead>
            <tbody>
                @foreach($annualReport->university_committees as $i => $c)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $c['name'] }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $c['entity'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        @if(count($annualReport->community_activities ?? []))
        <div style="font-weight:700;color:#334155;font-size:13px;margin-bottom:8px;">B. Community Service</div>
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="background:#f8fafc;">
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:44px;">#</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">Activity</th>
                <th style="padding:8px 12px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;width:180px;">Activity Type</th>
            </tr></thead>
            <tbody>
                @foreach($annualReport->community_activities as $i => $a)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;text-align:center;color:#94a3b8;font-size:12px;">{{ $i+1 }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $a['activity'] }}</td>
                    <td style="padding:8px 12px;border:1px solid #e2e8f0;">{{ $a['type'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @endif

    {{-- Section 5: Performance Development --}}
    @if($annualReport->performance_development)
    <div style="background:white;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:18px;">
        <div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
            <i data-lucide="trending-up" style="width:16px;height:16px;color:#4f46e5;"></i> Section 5: Performance Development
        </div>
        <div style="font-size:14px;color:#334155;line-height:1.8;background:#f8fafc;padding:14px;border-radius:8px;">
            {!! nl2br(e($annualReport->performance_development)) !!}
        </div>
    </div>
    @endif

</div>
@endsection
