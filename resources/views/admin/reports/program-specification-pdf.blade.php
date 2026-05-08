@php
    use App\Models\ProgramSpecification;
    
    // Logo Handling
    $uniLogo = public_path('images/university-logo.png');
    $facLogo = public_path('images/faculty-logo.png');
    $uniLogoReal = file_exists($uniLogo) ? realpath($uniLogo) : null;
    $facLogoReal = file_exists($facLogo) ? realpath($facLogo) : null;

    // ILO Categories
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
                $allIloCodes[] = ['cat' => $catKey, 'code' => $item['code']];
            }
        }
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Program Specification — {{ $program->getTranslation('name', 'en') }}</title>
    <style>
        @page { margin: 1.2cm; }
        body { 
            font-family: 'DejaVu Sans', sans-serif; 
            font-size: 9.5pt; 
            line-height: 1.4; 
            color: #000; 
            margin: 0; padding: 0;
        }
        
        /* Header */
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .header-table td { vertical-align: middle; padding: 2px; }
        .logo { max-height: 60px; max-width: 80px; }
        .header-text { text-align: center; font-size: 11pt; font-weight: bold; }
        
        .form-title { 
            text-align: center; 
            border-top: 1.5pt solid #000; 
            border-bottom: 1.5pt solid #000; 
            padding: 8px 0; 
            margin: 15px 0; 
            background-color: #f2f2f2;
        }
        .form-title h1 { margin: 0; font-size: 14pt; text-transform: uppercase; }
        
        /* Section Headers */
        .section-header { 
            background-color: #e0e0e0; 
            padding: 5px 10px; 
            font-weight: bold; 
            font-size: 11pt; 
            border: 1pt solid #000; 
            margin: 20px 0 10px; 
        }
        
        .sub-section-header {
            font-weight: bold;
            margin: 12px 0 6px;
            font-size: 10pt;
            text-decoration: underline;
        }

        /* Tables */
        table.full-grid { width: 100%; border-collapse: collapse; margin-bottom: 15px; table-layout: fixed; }
        table.full-grid th, table.full-grid td { border: 1pt solid #000; padding: 6px 8px; vertical-align: top; word-wrap: break-word; }
        table.full-grid th { background-color: #f5f5f5; font-weight: bold; text-align: center; font-size: 9pt; }
        
        .data-label { font-weight: bold; width: 30%; background-color: #f9f9f9; text-align: left; }
        
        /* Lists */
        .content-list { margin: 8px 0; padding-left: 25px; }
        .content-list li { margin-bottom: 5px; }
        
        .objectives-text { white-space: pre-wrap; margin: 10px 0; padding: 0 10px; }
        
        /* Matrix */
        .matrix-table { font-size: 7.5pt; }
        .matrix-table th, .matrix-table td { padding: 3px 2px; text-align: center; }
        .matrix-table .row-label { text-align: left; padding-left: 6px; font-weight: bold; font-size: 8.5pt; }

        /* Signatures */
        .signature-table { width: 100%; border-collapse: collapse; margin-top: 40px; }
        .signature-table td { width: 50%; padding: 10px; vertical-align: top; }
        .sig-line { border-bottom: 1pt solid #000; margin-top: 30px; margin-bottom: 5px; width: 200px; }

        /* Helpers */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .small { font-size: 9pt; }
        
        /* Page Break */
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
        <h1>Program Specification</h1>
        <div style="font-size: 10pt; margin-top: 5px;">Form (13)</div>
    </div>

    {{-- A. Basic Information --}}
    <div class="section-header">A. Basic Information</div>
    <table class="full-grid">
        <tr>
            <td class="data-label">Program Title:</td>
            <td>{{ $spec->getTranslation('program_title', 'en') ?? $program->getTranslation('name', 'en') }}</td>
        </tr>
        <tr>
            <td class="data-label">Program Type:</td>
            <td>{{ $spec->getTranslation('program_type', 'en') ?? 'Single' }}</td>
        </tr>
        <tr>
            <td class="data-label">Department:</td>
            <td>{{ $department?->getTranslation('name', 'en') ?? '—' }}</td>
        </tr>
        <tr>
            <td class="data-label">Coordinator:</td>
            <td>{{ $spec->getTranslation('coordinator_name', 'en') ?? '—' }}</td>
        </tr>
        <tr>
            <td class="data-label">Date of Approval:</td>
            <td>{{ optional($spec->approval_date)->format('Y/m/d') ?? '—' }}</td>
        </tr>
    </table>

    {{-- B. Professional Information --}}
    <div class="section-header">B. Professional Information</div>

    {{-- 1. General Objectives --}}
    <div class="sub-section-header">1. General Objectives of the Program</div>
    <div class="objectives-text">
        @if(!empty($spec->general_objectives))
            <ol class="content-list">
                @foreach($spec->general_objectives as $obj)
                    <li>{{ $obj }}</li>
                @endforeach
            </ol>
        @else
            No objectives defined.
        @endif
    </div>

    {{-- 2. ILOs --}}
    <div class="sub-section-header">2. Intended Learning Outcomes (ILOs)</div>
    @foreach($categories as $key => $catData)
        <div style="font-weight: bold; margin-top: 10px; font-size: 9.5pt;">{{ $catData['title'] }}</div>
        <table class="full-grid small">
            <thead>
                <tr><th style="width: 60px;">Code</th><th>Description</th></tr>
            </thead>
            <tbody>
                @forelse($catData['items'] as $ilo)
                    <tr>
                        <td class="text-center bold">{{ $ilo['code'] ?? '' }}</td>
                        <td>{{ $ilo['description'] ?? '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-center">None defined</td></tr>
                @endforelse
            </tbody>
        </table>
    @endforeach

    <div style="page-break-after: always;"></div>

    {{-- 10. Assessment Matrix --}}
    <div class="section-header">10. Student Assessment Methods Matrix</div>
    @if(count($allIloCodes) > 0)
    <table class="full-grid matrix-table">
        <thead>
            <tr>
                <th rowspan="2" class="row-label" style="width: 140px; font-size: 8.5pt;">Assessment Methods</th>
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
            @forelse($spec->student_assessment_methods ?? [] as $am)
                @php 
                    $measures = (string)($am['measures'] ?? '');
                    $selectedIlos = array_map('trim', explode(',', $measures));
                @endphp
                <tr>
                    <td class="row-label">{{ $am['method'] ?? '' }}</td>
                    @foreach($allIloCodes as $ilo)
                        <td style="font-size: 9pt; font-weight: bold;">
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
            Please define Program ILO codes in section 2 to generate the Assessment Matrix.
        </div>
    @endif

    {{-- 12. Skill Matrix --}}
    <div class="section-header">12. Matrix of Learning and Skills (Courses vs ILOs)</div>
    @if(count($allIloCodes) > 0)
    <table class="full-grid matrix-table">
        <thead>
            <tr>
                <th rowspan="2" class="row-label" style="width: 140px; font-size: 8.5pt;">Course Name</th>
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
            @forelse($spec->skill_matrix_data ?? [] as $row)
                @php 
                    $rowIlos = [];
                    foreach(['knowledge', 'intellectual', 'professional', 'general'] as $field) {
                        $fval = (string)($row[$field] ?? '');
                        if($fval) {
                            $rowIlos = array_merge($rowIlos, array_map('trim', explode(',', $fval)));
                        }
                    }
                    $rowIlos = array_unique($rowIlos);
                @endphp
                <tr>
                    <td class="row-label">{{ $row['course'] ?? '—' }}</td>
                    @foreach($allIloCodes as $ilo)
                        <td style="font-size: 9pt; font-weight: bold;">
                            {{ in_array($ilo['code'], $rowIlos) ? 'X' : '' }}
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
            Please define Program ILO codes in section 2 to generate the Skill Matrix.
        </div>
    @endif

    {{-- Signatures --}}
    <div class="avoid-break">
        <table class="signature-table">
            <tr>
                <td>
                    <div class="bold">Program Coordinator:</div>
                    <div style="margin-top: 10px;">Name: {{ $spec->signatory_name ?? '—' }}</div>
                    <div class="sig-line"></div>
                    <div>Signature</div>
                </td>
                <td class="text-right">
                    <div class="bold">Head of Department:</div>
                    <div style="margin-top: 10px;">Name: {{ $department?->head?->name ?? '—' }}</div>
                    <div class="sig-line" style="margin-left: auto;"></div>
                    <div>Signature</div>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="text-center" style="padding-top: 20px;">
                    <strong>Date of Approval:</strong> {{ optional($spec->signatory_date)->format('Y/m/d') ?? date('Y/m/d') }}
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
