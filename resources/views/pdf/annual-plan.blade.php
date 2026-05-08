<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; line-height: 1.5; color: #1f2937; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #374151; padding-bottom: 10px; }
        .header h1 { font-size: 18px; margin: 0; color: #111827; }
        .header h2 { font-size: 14px; margin: 5px 0 0; color: #4b5563; }
        
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .info-table td { padding: 5px 10px; border: 1px solid #e5e7eb; }
        .info-table .label { font-weight: bold; background: #f9fafb; width: 30%; }

        .section { margin-bottom: 20px; }
        .section-title { background: #1e293b; color: white; padding: 6px 12px; font-size: 13px; font-weight: bold; margin-bottom: 10px; }
        
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.data-table th, table.data-table td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        table.data-table th { background: #f3f4f6; font-weight: bold; font-size: 10px; text-transform: uppercase; }

        .sub-title { font-weight: bold; font-size: 11px; color: #374151; margin: 15px 0 8px; border-left: 3px solid #3b82f6; padding-left: 8px; }
        
        .footer { margin-top: 50px; }
        .signature-grid { width: 100%; }
        .signature-box { border-top: 1px solid #374151; padding-top: 10px; text-align: center; width: 45%; }
        
        .empty-msg { font-style: italic; color: #9ca3af; padding: 10px; text-align: center; border: 1px dashed #d1d5db; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $university ? $university->getTranslation('name', 'en') : 'Delta University' }}</h1>
        <h2>Annual Academic Plan for Faculty Member</h2>
        <div style="margin-top: 10px; font-weight: bold;">Academic Year: {{ $plan->academic_year }}</div>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Faculty</td>
            <td>{{ $faculty ? $faculty->getTranslation('name', 'en') : 'N/A' }}</td>
            <td class="label">Department</td>
            <td>{{ $department ? $department->getTranslation('name', 'en') : 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Name</td>
            <td>{{ $user?->name ?? 'N/A' }}</td>
            <td class="label">Specialization</td>
            <td>{{ $user?->specialization ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="section">
        <div class="section-title">First: Teaching</div>
        
        <div class="sub-title">A. Courses to be taught</div>
        @if(count($plan->courses_to_teach ?? []) > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 15%;">Code</th>
                        <th>Course Name</th>
                        <th style="width: 25%;">Semester / Level</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plan->courses_to_teach as $c)
                        <tr>
                            <td>{{ $c['code'] }}</td>
                            <td>{{ $c['name'] }}</td>
                            <td>{{ $c['semester'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-msg">No courses listed.</div>
        @endif

        <div class="sub-title">B. Courses to be developed + Areas of development</div>
        @if(count($plan->courses_to_develop ?? []) > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 30%;">Course</th>
                        <th>Areas of Development</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plan->courses_to_develop as $d)
                        <tr>
                            <td>{{ $d['name'] }}</td>
                            <td>{{ $d['development_areas'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-msg">No development plans listed.</div>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Second: Scientific Research & Intellectual Contributions</div>
        
        <div class="sub-title">A. Scientific Research (planned researches)</div>
        @if(count($plan->planned_research ?? []) > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Research Title</th>
                        <th style="width: 25%;">Expected Timeline</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plan->planned_research as $r)
                        <tr>
                            <td>{{ $r['title'] }}</td>
                            <td>{{ $r['timeline'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-msg">No planned researches listed.</div>
        @endif

        <div class="sub-title">B. Funding requested or obtained for research projects</div>
        @if(count($plan->research_funding ?? []) > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Project Name</th>
                        <th>Source</th>
                        <th>Amount & Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plan->research_funding as $f)
                        <tr>
                            <td>{{ $f['project'] }}</td>
                            <td>{{ $f['source'] }}</td>
                            <td>{{ $f['amount'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-msg">No research funding listed.</div>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Third: University & Community Service</div>
        
        <div class="sub-title">University Service</div>
        @if(count($plan->university_activities ?? []) > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Activity / Committee</th>
                        <th>Role / Responsibility</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plan->university_activities as $u)
                        <tr>
                            <td>{{ $u['activity'] }}</td>
                            <td>{{ $u['role'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-msg">No university activities listed.</div>
        @endif

        <div class="sub-title">Community Service</div>
        @if(count($plan->community_consultations ?? []) > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title / Activity</th>
                        <th>Scope / Audience</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plan->community_consultations as $cc)
                        <tr>
                            <td>{{ $cc['title'] }}</td>
                            <td>{{ $cc['scope'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-msg">No community services listed.</div>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Fourth: Performance & Capacity Development</div>
        
        <div class="sub-title">A. Development of teaching, research skills and performance</div>
        @if(count($plan->teaching_development ?? []) > 0)
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Development Area / Course</th>
                        <th>Method / Workshop</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plan->teaching_development as $td)
                        <tr>
                            <td>{{ $td['area'] }}</td>
                            <td>{{ $td['method'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-msg">No teaching development plans listed.</div>
        @endif

        @if($plan->other_capacity_details)
            <div class="sub-title">B. Other areas for capacity development</div>
            <div style="border: 1px solid #d1d5db; padding: 10px; background: #fefefe;">
                {{ $plan->other_capacity_details }}
            </div>
        @endif
    </div>

    <div class="footer">
        <table class="signature-grid">
            <tr>
                <td style="width: 50%;">
                    <div class="signature-box" style="margin: 0 auto;">
                        <div style="font-weight: bold; margin-bottom: 20px;">Faculty Member Signature</div>
                        <div>{{ $plan->signatory_name }}</div>
                        <div style="font-size: 9px; color: #6b7280;">Date: {{ $plan->signatory_date ? $plan->signatory_date->format('Y-m-d') : '____/____/____' }}</div>
                    </div>
                </td>
                <td style="width: 50%;">
                    <div class="signature-box" style="margin: 0 auto;">
                        <div style="font-weight: bold; margin-bottom: 20px;">Department Head Approval</div>
                        <div style="color: #6b7280;">(Signature & Date)</div>
                        @if($plan->status === 'approved')
                            <div style="margin-top: 5px; color: #059669; font-weight: bold;">APPROVED</div>
                            <div style="font-size: 9px;">By: {{ $plan->approver->name ?? 'HOD' }} on {{ $plan->approved_at ? $plan->approved_at->format('Y-m-d') : '' }}</div>
                        @endif
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
