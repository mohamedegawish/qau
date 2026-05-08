@php
    use App\Models\CourseSpecification;
    $bi = $spec->basic_info ?? [];
    $refTypeLabels = [
        'textbook' => 'Textbook',
        'reference_book' => 'Reference book',
        'journal' => 'Journal / Periodical',
        'website' => 'Website',
        'report' => 'Report / Standard',
        'other' => 'Other',
    ];
    $logoPath = public_path('images/university-logo.png');
    $logoReal = file_exists($logoPath) ? realpath($logoPath) : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Specification — {{ $course->code }}</title>
    <style>
        @page { margin: 1.6cm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10.5pt; line-height: 1.35; color: #222; }
        .hdr { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .hdr td { vertical-align: middle; padding: 4px 6px; }
        .logo { max-height: 72px; max-width: 110px; }
        .band { text-align: center; border-top: 2px solid #000; border-bottom: 2px solid #000; padding: 10px 0; margin: 12px 0 16px; }
        .band h1 { margin: 0; font-size: 15pt; text-transform: uppercase; letter-spacing: .04em; }
        .sec { background: #e8e8e8; padding: 6px 10px; font-weight: bold; font-size: 11pt; border: 1px solid #999; margin: 18px 0 8px; }
        table.grid { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.grid th, table.grid td { border: 1px solid #999; padding: 6px 8px; vertical-align: top; }
        table.grid th { background: #f2f2f2; font-size: 9.5pt; }
        .small { font-size: 9pt; }
        ul { margin: 6px 0; padding-left: 20px; }
        .pre { white-space: pre-wrap; padding: 8px; border: 1px solid #ccc; }
        .sig { margin-top: 28px; width: 100%; border-collapse: collapse; }
        .sig td { width: 50%; padding: 10px 8px; vertical-align: top; }
        .muted { color: #555; font-size: 9pt; }
    </style>
</head>
<body>
    <table class="hdr">
        <tr>
            <td style="width: 38%;" class="small">
                <strong>University:</strong> {{ $university?->getTranslation('name', 'en') ?? '' }}<br>
                <strong>Faculty:</strong> {{ $faculty?->getTranslation('name', 'en') ?? '' }}<br>
                <strong>Department:</strong> {{ $department?->getTranslation('name', 'en') ?? '' }}
            </td>
            <td style="width: 24%; text-align: center;">
                @if($logoReal)
                    <img class="logo" src="file://{{ str_replace('\\', '/', $logoReal) }}" alt="">
                @else
                    <span style="font-weight: bold;">{{ config('app.name', 'QA') }}</span>
                @endif
            </td>
            <td style="width: 38%; text-align: right;" class="small">
                <strong>Form No.</strong> 12<br>
                <strong>Program:</strong> {{ $bi['program'] ?? '—' }}<br>
                <strong>Course:</strong> {{ $course->code }}
            </td>
        </tr>
    </table>

    <div class="band">
        <h1>Course Specification</h1>
    </div>

    <div class="sec">1. Basic Information</div>
    <table class="grid">
        <tr><th style="width: 28%;">Course title</th><td>{{ $course->getTranslation('name', 'en') }}</td></tr>
        <tr><th>Course code</th><td>{{ $course->code }}</td></tr>
        <tr><th>Academic year</th><td>{{ $spec->academic_year ?? '—' }}</td></tr>
        <tr><th>Date of approval</th><td>{{ optional($spec->signatory_date)->format('Y-m-d') ?? '—' }}</td></tr>
        <tr><th>Credit hours</th><td>{{ $course->credits }}</td></tr>
        <tr><th>Prerequisite(s)</th><td>
            @if(!empty($spec->prerequisites))
                @foreach($spec->prerequisites as $p){{ trim($p['req'] ?? '') }}@if(!$loop->last), @endif @endforeach
            @else
                —
            @endif
        </td></tr>
        <tr><th>Contact hours / week</th><td>
            Lecture: {{ $bi['lectures'] ?? '—' }} &nbsp;|&nbsp;
            Tutorial: {{ $bi['tutorials'] ?? '—' }} &nbsp;|&nbsp;
            Practical: {{ $bi['practical'] ?? '—' }}
            @if(!empty($bi['total_per_week']))
                &nbsp;|&nbsp; <strong>Total:</strong> {{ $bi['total_per_week'] }}
            @endif
        </td></tr>
    </table>

    <div class="sec">2. Course Objectives</div>
    <div class="pre small">{{ $spec->course_objectives ?: '—' }}</div>

    <div class="sec">3. Intended Learning Outcomes (ILOs)</div>
    @foreach(['knowledge' => 'A. Knowledge and Understanding', 'intellectual' => 'B. Intellectual Skills', 'professional' => 'C. Professional and Practical Skills', 'general' => 'D. General and Transferable Skills'] as $key => $title)
        <div style="font-weight: bold; margin: 10px 0 4px;">{{ $title }}</div>
        <table class="grid small">
            @php $field = 'ilos_' . $key; @endphp
            @forelse($spec->$field ?? [] as $ilo)
                <tr>
                    <td style="width: 18%; font-weight: bold;">{{ $ilo['code'] ?? '' }}</td>
                    <td>{{ $ilo['desc'] ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="2">—</td></tr>
            @endforelse
        </table>
    @endforeach

    <div class="sec">4. Contents</div>
    <table class="grid small">
        <thead>
            <tr>
                <th style="width: 36px;">No.</th>
                <th>Topic</th>
                <th style="width: 72px;">Contact hrs</th>
                <th style="width: 64px;">Lectures</th>
                <th style="width: 80px;">Prac / Tut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($spec->course_content ?? [] as $i => $row)
                <tr>
                    <td style="text-align: center;">{{ $i + 1 }}</td>
                    <td>{{ $row['topic'] ?? '' }}</td>
                    <td>{{ $row['contact_hours'] ?? '' }}</td>
                    <td>{{ $row['lectures'] ?? '' }}</td>
                    <td>{{ $row['practical'] ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">—</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="sec">5. Teaching and Learning Methods</div>
    @if(!empty($spec->teaching_methods))
        <ul class="small">
            @foreach($spec->teaching_methods as $tm)
                <li>{{ $tm['method'] ?? '' }}</li>
            @endforeach
        </ul>
    @else
        <p class="small">—</p>
    @endif

    <div class="sec">6. Student Assessment Methods</div>
    <div style="font-weight: bold; margin: 8px 0 4px;" class="small">a. Assessment methods</div>
    <table class="grid small">
        <thead>
            <tr><th>Method</th><th>ILOs</th></tr>
        </thead>
        <tbody>
            @forelse($spec->assessment_methods ?? [] as $row)
                <tr>
                    <td>{{ $row['method'] ?? '' }}</td>
                    <td>{{ CourseSpecification::formatIloCellForDisplay($row['ilos'] ?? []) }}</td>
                </tr>
            @empty
                <tr><td colspan="2">—</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="font-weight: bold; margin: 12px 0 4px;" class="small">b. Assessment schedule</div>
    <table class="grid small">
        <thead><tr><th>Method</th><th>Timing / week</th></tr></thead>
        <tbody>
            @forelse($spec->assessment_schedule ?? [] as $row)
                <tr><td>{{ $row['method'] ?? '' }}</td><td>{{ $row['week'] ?? '' }}</td></tr>
            @empty
                <tr><td colspan="2">—</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="font-weight: bold; margin: 12px 0 4px;" class="small">c. Weighting of assessments</div>
    <table class="grid small">
        <thead><tr><th>Method</th><th>Weight %</th></tr></thead>
        <tbody>
            @forelse($spec->assessment_weighting ?? [] as $row)
                <tr><td>{{ $row['method'] ?? '' }}</td><td>{{ $row['weight'] ?? '' }}</td></tr>
            @empty
                <tr><td colspan="2">—</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="sec">7. List of References</div>
    <table class="grid small">
        <thead><tr><th>Citation</th><th style="width: 120px;">Type</th></tr></thead>
        <tbody>
            @forelse($spec->reference_items ?? [] as $ref)
                <tr>
                    <td>{{ $ref['citation'] ?? '' }}</td>
                    <td>{{ $refTypeLabels[$ref['ref_type'] ?? ''] ?? ($ref['ref_type'] ?? '') }}</td>
                </tr>
            @empty
                <tr><td colspan="2">—</td></tr>
            @endforelse
        </tbody>
    </table>
    @if(!empty($spec->references))
        <p class="small muted" style="margin-top:8px;"><strong>Notes:</strong></p>
        <div class="pre small">{{ $spec->references }}</div>
    @endif

    <div class="sec">8. Matrix of Learning and Skills</div>
    <table class="grid small" style="font-size: 8.8pt;">
        <thead>
            <tr>
                <th>Content</th>
                <th style="width: 44px;">Week</th>
                <th>Knowledge (A)</th>
                <th>Intellectual (B)</th>
                <th>Professional (C)</th>
                <th>General (D)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($spec->skills_matrix ?? [] as $row)
                <tr>
                    <td>{{ $row['content'] ?? '' }}</td>
                    <td style="text-align:center;">{{ $row['week'] ?? '' }}</td>
                    <td>{{ CourseSpecification::formatIloCellForDisplay($row['knowledge'] ?? []) }}</td>
                    <td>{{ CourseSpecification::formatIloCellForDisplay($row['intellectual'] ?? []) }}</td>
                    <td>{{ CourseSpecification::formatIloCellForDisplay($row['professional'] ?? []) }}</td>
                    <td>{{ CourseSpecification::formatIloCellForDisplay($row['general'] ?? []) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">—</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="sig small">
        <tr>
            <td>
                <strong>Course Coordinator</strong><br>
                {{ $spec->signatory_name ?? '—' }}<br><br>
                Signature: ____________________
            </td>
            <td style="text-align: right;">
                <strong>Head of Department</strong><br>
                {{ $department?->head?->name ?? '—' }}<br><br>
                Signature: ____________________
            </td>
        </tr>
    </table>
</body>
</html>
