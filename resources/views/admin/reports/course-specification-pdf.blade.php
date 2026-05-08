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
    
    // Logo Handling
    $uniLogo = public_path('images/university-logo.png');
    $facLogo = public_path('images/faculty-logo.png');
    $uniLogoReal = file_exists($uniLogo) ? realpath($uniLogo) : null;
    $facLogoReal = file_exists($facLogo) ? realpath($facLogo) : null;

    // Collect all ILOs for the matrix
    $categories = [
        'A' => ['title' => 'Knowledge & Understanding', 'items' => $spec->ilos_knowledge ?? []],
        'B' => ['title' => 'Intellectual Skills', 'items' => $spec->ilos_intellectual ?? []],
        'C' => ['title' => 'Professional Skills', 'items' => $spec->ilos_professional ?? []],
        'D' => ['title' => 'General Skills', 'items' => $spec->ilos_general ?? []],
    ];

    $allIloCodes = [];
    foreach ($categories as $catKey => $catData) {
        foreach ($catData['items'] as $item) {
            if (!empty($item['code'])) {
                $allIloCodes[] = [
                    'cat' => $catKey,
                    'code' => $item['code']
                ];
            }
        }
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Specification — {{ $course->code }}</title>
    <style>
        @page { 
            margin: 1.0cm; 
        }
        body { 
            font-family: 'DejaVu Sans', sans-serif; 
            font-size: 9.5pt; 
            line-height: 1.3; 
            color: #000; 
            margin: 0;
            padding: 0;
        }
        
        /* Header */
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        .header-table td { vertical-align: middle; padding: 2px; }
        .logo { max-height: 55px; max-width: 75px; }
        .header-text { text-align: center; font-size: 10pt; font-weight: bold; }
        
        .form-title { 
            text-align: center; 
            border-top: 1.5pt solid #000; 
            border-bottom: 1.5pt solid #000; 
            padding: 5px 0; 
            margin: 10px 0; 
            background-color: #f2f2f2;
        }
        .form-title h1 { margin: 0; font-size: 13pt; text-transform: uppercase; }
        
        /* Section Headers */
        .section-header { 
            background-color: #dfdfdf; 
            padding: 4px 8px; 
            font-weight: bold; 
            font-size: 10.5pt; 
            border: 1pt solid #000; 
            margin: 15px 0 8px; 
        }
        
        .sub-section-header {
            font-weight: bold;
            margin: 8px 0 4px;
            font-size: 9.5pt;
            text-decoration: underline;
        }

        /* Tables */
        table.full-grid { width: 100%; border-collapse: collapse; margin-bottom: 12px; table-layout: fixed; }
        table.full-grid th, table.full-grid td { border: 1pt solid #000; padding: 4px 6px; vertical-align: top; word-wrap: break-word; }
        table.full-grid th { background-color: #f0f0f0; font-weight: bold; text-align: center; font-size: 8.5pt; }
        
        .data-label { font-weight: bold; width: 28%; background-color: #f7f7f7; text-align: left; }
        
        /* Lists */
        .content-list { margin: 4px 0; padding-left: 20px; }
        .content-list li { margin-bottom: 2px; }
        
        .objectives-text { white-space: pre-wrap; margin: 8px 0; padding: 0 8px; font-size: 9pt; }
        
        /* Signatures */
        .signature-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .signature-table td { width: 50%; padding: 5px 10px; vertical-align: top; }
        .sig-line { border-bottom: 1pt solid #000; margin-top: 25px; margin-bottom: 4px; width: 180px; }

        /* Helpers */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .small { font-size: 8.5pt; }
        .x-small { font-size: 7.5pt; }
        
        .matrix-table th, .matrix-table td { padding: 2px 1px; font-size: 7pt; }
        .matrix-table .method-col { text-align: left; padding-left: 4px; font-size: 8.5pt; }
        
        /* Page Break Avoidance */
        .avoid-break { page-break-inside: avoid; }
    </style>
</head>
<body>

    {{-- Header Section --}}
    <table class="header-table">
        <tr>
            <td style="width: 80px;">
                @if($uniLogoReal)
                    <img src="file://{{ str_replace('\\', '/', $uniLogoReal) }}" class="logo">
                @endif
            </td>
            <td class="header-text">
                {{ $university?->getTranslation('name', 'en') ?? 'Delta University for Science and Technology' }}<br>
                Faculty of {{ $faculty?->getTranslation('name', 'en') ?? 'Engineering' }}<br>
                {{ $department?->getTranslation('name', 'en') ?? 'Department' }}
            </td>
            <td style="width: 80px; text-align: right;">
                @if($facLogoReal)
                    <img src="file://{{ str_replace('\\', '/', $facLogoReal) }}" class="logo">
                @endif
            </td>
        </tr>
    </table>

    <div class="form-title">
        <h1>Course Specifications</h1>
    </div>

    <div style="margin-bottom: 8px; font-size: 9.5pt;">
        <strong>Program:</strong> {{ $bi['program'] ?? '—' }}<br>
        <strong>Academic Year:</strong> {{ $spec->academic_year ?? '—' }}
    </div>

    {{-- 1. Basic Information --}}
    <div class="section-header">1. Basic Information</div>
    <table class="full-grid">
        <tr>
            <td class="data-label">Course Title:</td>
            <td>{{ $course->getTranslation('name', 'en') }}</td>
        </tr>
        <tr>
            <td class="data-label">Course Code:</td>
            <td>{{ $course->code }}</td>
        </tr>
        <tr>
            <td class="data-label">Credit Hours:</td>
            <td>{{ $course->credits }} Units</td>
        </tr>
        <tr>
            <td class="data-label">Prerequisite(s):</td>
            <td>
                @if(!empty($spec->prerequisites))
                    @foreach($spec->prerequisites as $p){{ trim($p['req'] ?? '') }}@if(!$loop->last), @endif @endforeach
                @else
                    None
                @endif
            </td>
        </tr>
        <tr>
            <td class="data-label">Contact Hours / week:</td>
            <td>
                <table style="width: 100%; border: none; border-collapse: collapse;">
                    <tr>
                        <td style="border: none; padding: 0;">Lecture: {{ $bi['lectures'] ?? '0' }}</td>
                        <td style="border: none; padding: 0;">Tutorial: {{ $bi['tutorials'] ?? '0' }}</td>
                        <td style="border: none; padding: 0;">Practical: {{ $bi['practical'] ?? '0' }}</td>
                        <td style="border: none; padding: 0;"><strong>Total: {{ $bi['total_per_week'] ?? (($bi['lectures'] ?? 0) + ($bi['tutorials'] ?? 0) + ($bi['practical'] ?? 0)) }}</strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- 2. Course Objectives --}}
    <div class="section-header">2. Course Objectives</div>
    <div class="objectives-text">
        @if($spec->course_objectives)
            @php
                $objectives = array_filter(explode("\n", str_replace("\r", "", $spec->course_objectives)));
            @endphp
            @if(count($objectives) > 0)
                <div style="padding-left: 0;">
                    @foreach($objectives as $index => $obj)
                        <div style="margin-bottom: 5px;">2.{{ $index + 1 }} {{ trim($obj) }}</div>
                    @endforeach
                </div>
            @else
                {{ $spec->course_objectives }}
            @endif
        @else
            No objectives defined.
        @endif
    </div>

    {{-- 3. ILOs --}}
    <div class="section-header">3. Intended Learning Outcomes (ILOs)</div>
    @foreach($categories as $key => $catData)
        <div class="sub-section-header">{{ $catData['title'] }}</div>
        <table class="full-grid small">
            <thead>
                <tr>
                    <th style="width: 55px;">Code</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @forelse($catData['items'] as $ilo)
                    <tr>
                        <td class="text-center bold">{{ $ilo['code'] ?? '' }}</td>
                        <td style="text-align: left;">{{ $ilo['desc'] ?? '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-center">None defined</td></tr>
                @endforelse
            </tbody>
        </table>
    @endforeach

    <div style="page-break-after: always;"></div>

    {{-- 4. Contents --}}
    <div class="section-header">4. Contents</div>
    <table class="full-grid small">
        <thead>
            <tr>
                <th style="width: 25px;">No.</th>
                <th>Topic</th>
                <th style="width: 60px;">Contact hrs</th>
                <th style="width: 55px;">Lectures</th>
                <th style="width: 70px;">Prac/Tut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($spec->course_content ?? [] as $i => $row)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td style="text-align: left;">{{ $row['topic'] ?? '' }}</td>
                    <td class="text-center">{{ $row['contact_hours'] ?? '' }}</td>
                    <td class="text-center">{{ $row['lectures'] ?? '' }}</td>
                    <td class="text-center">{{ $row['practical'] ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">None defined</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- 5. Teaching and Learning Methods --}}
    <div class="section-header">5. Teaching and Learning Methods</div>
    @if(!empty($spec->teaching_methods))
        <ul class="content-list small">
            @foreach($spec->teaching_methods as $tm)
                <li>{{ $tm['method'] ?? '' }}</li>
            @endforeach
        </ul>
    @else
        <p class="small">None defined</p>
    @endif

    {{-- 6. Student Assessment Methods --}}
    <div class="section-header">6. Student Assessment Methods</div>
    
    <div class="sub-section-header">a. Assessment methods (Matrix mapping)</div>
    @if(count($allIloCodes) > 0)
    <table class="full-grid matrix-table">
        <thead>
            <tr>
                <th rowspan="2" class="method-col" style="width: 140px; font-size: 8.5pt;">Assessment Methods</th>
                @foreach($categories as $catKey => $catData)
                    @php $catCount = collect($catData['items'])->filter(fn($i) => !empty($i['code']))->count(); @endphp
                    @if($catCount > 0)
                        <th colspan="{{ $catCount }}" style="font-size: 7.5pt; background-color: #e9e9e9;">{{ $catData['title'] }}</th>
                    @endif
                @endforeach
            </tr>
            <tr>
                @foreach($allIloCodes as $ilo)
                    <th style="width: 20px; font-size: 7pt; background-color: #f5f5f5;">{{ $ilo['code'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($spec->assessment_methods ?? [] as $am)
                @php $selectedIlos = CourseSpecification::normalizeIloList($am['ilos'] ?? []); @endphp
                <tr>
                    <td class="method-col bold" style="font-size: 8.5pt;">{{ $am['method'] ?? '' }}</td>
                    @foreach($allIloCodes as $ilo)
                        <td class="text-center" style="font-size: 9pt; font-weight: bold;">
                            {{ in_array($ilo['code'], $selectedIlos) ? 'X' : '' }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($allIloCodes) + 1 }}" class="text-center">None defined</td></tr>
            @endforelse
        </tbody>
    </table>
    @else
        <div style="border: 1pt solid #000; padding: 10px; text-align: center; font-size: 9pt;">
            Please define ILO codes in section 3 to generate the Assessment Matrix.
        </div>
    @endif

    <div style="width: 100%; margin-top: 10px;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 52%; vertical-align: top; padding: 0;">
                    <div class="sub-section-header">b. Assessment schedule</div>
                    <table class="full-grid small">
                        <thead>
                            <tr><th style="text-align: left;">Method</th><th style="width: 90px;">Timing (Week No.)</th></tr>
                        </thead>
                        <tbody>
                            @forelse($spec->assessment_schedule ?? [] as $row)
                                <tr><td>{{ $row['method'] ?? '' }}</td><td class="text-center">{{ $row['week'] ?? '' }}</td></tr>
                            @empty
                                <tr><td colspan="2" class="text-center">—</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </td>
                <td style="width: 4%;"></td>
                <td style="width: 44%; vertical-align: top; padding: 0;">
                    <div class="sub-section-header">c. Weighting of assessments</div>
                    <table class="full-grid small">
                        <thead>
                            <tr><th style="text-align: left;">Method</th><th style="width: 70px;">Weight %</th></tr>
                        </thead>
                        <tbody>
                            @forelse($spec->assessment_weighting ?? [] as $row)
                                <tr><td>{{ $row['method'] ?? '' }}</td><td class="text-center">{{ $row['weight'] ?? '' }}%</td></tr>
                            @empty
                                <tr><td colspan="2" class="text-center">—</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    {{-- 7. List of References --}}
    <div class="section-header">7. List of References</div>
    <table class="full-grid small">
        <thead>
            <tr>
                <th>Reference / Citation</th>
                <th style="width: 100px;">Type</th>
            </tr>
        </thead>
        <tbody>
            @forelse($spec->reference_items ?? [] as $ref)
                <tr>
                    <td style="text-align: left;">{{ $ref['citation'] ?? '' }}</td>
                    <td class="text-center">{{ $refTypeLabels[$ref['ref_type'] ?? ''] ?? ($ref['ref_type'] ?? 'Other') }}</td>
                </tr>
            @empty
                <tr><td colspan="2" class="text-center">None defined</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($spec->references)
        <div class="small bold" style="margin-top: 5px;">Additional Notes:</div>
        <div class="small objectives-text">{{ $spec->references }}</div>
    @endif

    <div style="page-break-after: always;"></div>

    {{-- 8. Matrix of Learning and Skills --}}
    <div class="section-header">8. Matrix of Learning and Skills</div>
    <table class="full-grid" style="font-size: 8pt;">
        <thead>
            <tr>
                <th rowspan="2" style="width: 180px;">Course Contents</th>
                <th rowspan="2" style="width: 40px;">Study Week</th>
                <th colspan="4">ILOs Codes</th>
            </tr>
            <tr>
                <th style="width: 75px;">Knowledge (A)</th>
                <th style="width: 75px;">Intellectual (B)</th>
                <th style="width: 75px;">Professional (C)</th>
                <th style="width: 75px;">General (D)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($spec->skills_matrix ?? [] as $row)
                <tr>
                    <td style="text-align: left;">{{ $row['content'] ?? '' }}</td>
                    <td class="text-center">{{ $row['week'] ?? '' }}</td>
                    <td class="text-center">{{ CourseSpecification::formatIloCellForDisplay($row['knowledge'] ?? []) }}</td>
                    <td class="text-center">{{ CourseSpecification::formatIloCellForDisplay($row['intellectual'] ?? []) }}</td>
                    <td class="text-center">{{ CourseSpecification::formatIloCellForDisplay($row['professional'] ?? []) }}</td>
                    <td class="text-center">{{ CourseSpecification::formatIloCellForDisplay($row['general'] ?? []) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">None defined</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Signatures --}}
    <div class="avoid-break">
        <table class="signature-table">
            <tr>
                <td>
                    <div class="bold">Course Coordinator:</div>
                    <div style="margin-top: 8px;">Name: {{ $spec->signatory_name ?? '—' }}</div>
                    <div class="sig-line"></div>
                    <div class="small">Signature</div>
                </td>
                <td class="text-right">
                    <div class="bold">Head of Department:</div>
                    <div style="margin-top: 8px;">Name: {{ $department?->head?->name ?? '—' }}</div>
                    <div class="sig-line" style="margin-left: auto;"></div>
                    <div class="small">Signature</div>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="text-center" style="padding-top: 15px;">
                    <strong>Date:</strong> {{ optional($spec->signatory_date)->format('Y/m/d') ?? date('Y/m/d') }}
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
