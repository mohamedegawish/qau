<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 12px; color: #111; direction: ltr; line-height: 1.6; padding: 20px; }
        .header { text-align: center; margin-bottom: 24px; border-bottom: 3px double #333; padding-bottom: 16px; }
        .header h1 { font-size: 16px; margin-bottom: 4px; }
        .header h2 { font-size: 14px; color: #444; margin-bottom: 4px; }
        .header h3 { font-size: 13px; color: #666; }
        .form-title { background: #f0f0f0; padding: 8px 12px; font-size: 14px; font-weight: bold; text-align: center; margin: 16px 0 12px; border: 1px solid #ccc; }
        .section { margin-bottom: 16px; }
        .section-title { background: #e8e8e8; padding: 6px 12px; font-weight: bold; font-size: 13px; border-bottom: 1px solid #bbb; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table th, table td { border: 1px solid #bbb; padding: 6px 8px; text-align: left; font-size: 11px; }
        table th { background: #f0f0f0; font-weight: bold; }
        .info-row { display: flex; margin-bottom: 4px; }
        .info-label { font-weight: bold; min-width: 150px; }
        .signature { margin-top: 40px; border-top: 1px solid #333; padding-top: 12px; }
        .items-list { padding-left: 20px; }
        .items-list li { margin-bottom: 4px; }
        p { margin-bottom: 6px; }
    </style>
</head>
<body>

<div class="header">
    @if($university)
        <h1>{{ $university->getTranslation('name', 'en') ?? $university->name }}</h1>
    @endif
    @if($faculty)
        <h2>{{ $faculty->getTranslation('name', 'en') ?? $faculty->name }}</h2>
    @endif
    @if($department)
        <h3>Department: {{ $department->getTranslation('name', 'en') ?? $department->name }}</h3>
    @endif
</div>

<div class="form-title">{{ $title }}</div>

{{-- Basic Info --}}
<div class="section">
    <div class="section-title">A - Basic Information</div>
    <table>
        <tr><th style="width: 30%;">Program Name</th><td>{{ $program->getTranslation('name', 'en') ?? '' }}</td></tr>
        <tr><th>Program Type</th><td>{{ $program->program_type ?? '' }}</td></tr>
        <tr><th>Degree</th><td>{{ $program->degree ?? '' }}</td></tr>
        <tr><th>Total Credits</th><td>{{ $program->total_credits ?? '' }}</td></tr>
        <tr><th>Program Coordinator</th><td>{{ $spec->coordinator_name ?? '' }}</td></tr>
        <tr><th>Approval Date</th><td>{{ $spec->approval_date?->format('Y-m-d') ?? '' }}</td></tr>
    </table>
</div>

{{-- Objectives --}}
@if($spec->general_objectives && count($spec->general_objectives))
<div class="section">
    <div class="section-title">B-1: General Objectives of the Program</div>
    <ol class="items-list">
        @foreach($spec->general_objectives as $obj)
            <li>{{ $obj }}</li>
        @endforeach
    </ol>
</div>
@endif

{{-- ILOs --}}
@foreach(['ilos_knowledge' => 'a- Knowledge and Understanding', 'ilos_intellectual' => 'b- Intellectual Skills', 'ilos_professional' => 'c- Professional Skills', 'ilos_general' => 'd- General Skills'] as $field => $label)
    @if($spec->$field && count($spec->$field))
    <div class="section">
        <div class="section-title">B-2: Learning Outcomes — {{ $label }}</div>
        <table>
            <thead><tr><th style="width: 15%;">Code</th><th>Description</th></tr></thead>
            <tbody>
                @foreach($spec->$field as $ilo)
                    <tr><td>{{ $ilo['code'] ?? '' }}</td><td>{{ $ilo['description'] ?? '' }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
@endforeach

{{-- Signature --}}
<div class="signature">
    <table>
        <tr>
            <th style="width: 30%;">Signatory Name</th><td>{{ $spec->signatory_name ?? '' }}</td>
            <th style="width: 20%;">Date</th><td>{{ $spec->signatory_date?->format('Y-m-d') ?? '' }}</td>
        </tr>
    </table>
</div>

</body>
</html>
