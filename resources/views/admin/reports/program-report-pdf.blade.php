@php
    // Logo Handling
    $uniLogo = public_path('images/university-logo.png');
    $facLogo = public_path('images/faculty-logo.png');
    $uniLogoReal = file_exists($uniLogo) ? realpath($uniLogo) : null;
    $facLogoReal = file_exists($facLogo) ? realpath($facLogo) : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Annual Program Report — {{ $report->academic_year }}</title>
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
        table.full-grid th { background-color: #f5f5f5; font-weight: bold; text-align: left; font-size: 9.5pt; }
        
        .data-label { font-weight: bold; width: 40%; background-color: #f9f9f9; }
        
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
        <h1>Annual Program Report</h1>
        <div style="font-size: 10pt; margin-top: 5px;">Form (15)</div>
    </div>

    {{-- Basic Information --}}
    <div class="section-header">A. Basic Information</div>
    <table class="full-grid">
        <tr>
            <td class="data-label">Program Title:</td>
            <td>{{ $report->getTranslation('program_title', 'en') ?? $program->getTranslation('name', 'en') }}</td>
        </tr>
        <tr>
            <td class="data-label">Academic Year:</td>
            <td>{{ $report->academic_year }}</td>
        </tr>
        <tr>
            <td class="data-label">Specialty:</td>
            <td>{{ $report->getTranslation('specialty', 'en') ?? '—' }}</td>
        </tr>
        <tr>
            <td class="data-label">Duration:</td>
            <td>{{ $report->duration ?? '—' }}</td>
        </tr>
    </table>

    {{-- Statistics --}}
    <div class="section-header">B. Statistics</div>
    <table class="full-grid">
        <thead>
            <tr><th colspan="2">Student Statistics</th></tr>
        </thead>
        <tbody>
            @forelse($report->statistics_data ?? [] as $label => $val)
                <tr>
                    <td class="data-label">{{ ucfirst(str_replace('_', ' ', $label)) }}:</td>
                    <td>{{ $val }}</td>
                </tr>
            @empty
                <tr><td colspan="2" class="text-center">No data available</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Academic Standards --}}
    <div class="section-header">C. Academic Standards</div>
    <table class="full-grid">
        <tbody>
            @foreach($report->academic_standards_data ?? [] as $label => $val)
                <tr>
                    <td class="data-label">{{ ucfirst(str_replace('_', ' ', $label)) }}:</td>
                    <td>{{ $val }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Student Assessment --}}
    <div class="section-header">D. Student Assessment</div>
    <table class="full-grid">
        <tbody>
            @foreach($report->student_assessment_data ?? [] as $label => $val)
                <tr>
                    <td class="data-label">{{ ucfirst(str_replace('_', ' ', $label)) }}:</td>
                    <td>{{ $val }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Learning Resources --}}
    <div class="section-header">E. Learning Resources</div>
    <table class="full-grid">
        <tbody>
            @foreach($report->learning_resources_data ?? [] as $label => $val)
                <tr>
                    <td class="data-label">{{ ucfirst(str_replace('_', ' ', $label)) }}:</td>
                    <td>{{ $val }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Quality Management --}}
    <div class="section-header">F. Quality Management</div>
    <table class="full-grid">
        <tbody>
            @foreach($report->quality_management_data ?? [] as $label => $val)
                <tr>
                    <td class="data-label">{{ ucfirst(str_replace('_', ' ', $label)) }}:</td>
                    <td>{{ $val }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Development Proposals --}}
    <div class="section-header">G. Development Proposals</div>
    <table class="full-grid">
        <tbody>
            @foreach($report->development_proposals_data ?? [] as $label => $val)
                <tr>
                    <td class="data-label">{{ ucfirst(str_replace('_', ' ', $label)) }}:</td>
                    <td>{{ $val }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Signatures --}}
    <div class="avoid-break">
        <table class="signature-table">
            <tr>
                <td>
                    <div class="bold">Program Coordinator:</div>
                    <div style="margin-top: 10px;">Name: {{ $report->signatory_name ?? '—' }}</div>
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
                    <strong>Date:</strong> {{ optional($report->signatory_date)->format('Y/m/d') ?? date('Y/m/d') }}
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
