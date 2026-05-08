<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<title>Form No. (13) — {{ $program->getTranslation('name','en') }}</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',Tahoma,sans-serif;font-size:12pt;color:#111;line-height:1.6;direction:ltr;padding:20px}
h1{font-size:16pt;text-align:center;margin-bottom:5px}
h2{font-size:14pt;margin:15px 0 8px;border-bottom:2px solid #333;padding-bottom:4px}
h3{font-size:12pt;margin:10px 0 5px;color:#333}
table{width:100%;border-collapse:collapse;margin:8px 0 15px;font-size:11pt}
th,td{border:1px solid #333;padding:6px 8px;text-align:left}
th{background:#e8e8e8;font-weight:700}
.header{text-align:center;margin-bottom:20px;border-bottom:3px double #333;padding-bottom:10px}
.header img{height:60px}
.header h1{margin:8px 0 3px}
.info-bar{display:flex;justify-content:space-between;margin-bottom:15px;font-size:11pt}
.info-bar span{font-weight:700}
.section{margin-bottom:15px;page-break-inside:avoid}
.sig-box{margin-top:40px;display:flex;justify-content:space-between}
.sig-box div{text-align:center;width:40%}
.sig-box .line{border-bottom:1px solid #333;margin-top:40px;margin-bottom:5px}
ol,ul{margin:5px 20px;font-size:11pt}
.no-print{margin:15px 0}
@media print{
    .no-print{display:none!important}
    body{padding:0}
    @page{margin:15mm}
}
</style>
</head>
<body>
<div class="no-print" style="text-align:center;padding:10px;background:#2563eb;border-radius:8px">
    <button onclick="window.print()" style="padding:10px 30px;font-size:14pt;background:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:700">Print Form</button>
    <a href="{{ route('dh.specifications.show',$program) }}" style="padding:10px 30px;font-size:14pt;background:#f1f5f9;border:none;border-radius:6px;text-decoration:none;color:#333;margin-left:10px">Go Back</a>
</div>

<div class="header">
    <h1>Delta University for Science and Technology</h1>
    <p>Faculty of {{ $program->department->faculty->getTranslation('name','en') ?? '' }} — Department of {{ $program->department->getTranslation('name','en') }}</p>
    <h1 style="margin-top:10px">Form No. (13)<br>Academic Program Specification</h1>
</div>

{{-- A- Basic Information --}}
<div class="section">
    <h2>A- Basic Information</h2>
    <table>
        <tr><td style="width:30%;font-weight:700">Program Name</td><td>{{ $program->getTranslation('name','en') }}</td></tr>
        <tr><td style="font-weight:700">Program Nature</td><td>{{ $spec->getTranslation('program_type','en') ?? $program->program_type_label ?? '' }}</td></tr>
        <tr><td style="font-weight:700">Responsible Department</td><td>{{ $program->department->getTranslation('name','en') }}</td></tr>
        <tr><td style="font-weight:700">Program Coordinator</td><td>{{ $spec->coordinator_name ?? '' }}</td></tr>
        <tr><td style="font-weight:700">Approval Date</td><td>{{ optional($spec->approval_date)->format('Y/m/d') ?? '—' }}</td></tr>
    </table>
</div>

{{-- B-1: General Objectives --}}
<div class="section">
    <h2>B-1: General Objectives of the Program</h2>
    @if(!empty($spec->general_objectives))
        <ol>@foreach($spec->general_objectives as $obj)<li>{{ $obj }}</li>@endforeach</ol>
    @else <p>Objectives have not been defined yet.</p> @endif
</div>

{{-- B-2: ILOs --}}
<div class="section">
    <h2>B-2: Intended Learning Outcomes (ILOs)</h2>
    @foreach(['ilos_knowledge'=>'A- Knowledge and Understanding','ilos_intellectual'=>'B- Intellectual Abilities','ilos_professional'=>'C- Professional and Practical Skills','ilos_general'=>'D- General Skills'] as $field=>$title)
        <h3>{{ $title }}</h3>
        @if(!empty($spec->$field))
            <table><thead><tr><th style="width:60px">Code</th><th>Description</th></tr></thead><tbody>
            @foreach($spec->$field as $ilo)<tr><td style="text-align:center;font-weight:700">{{ $ilo['code'] ?? '' }}</td><td>{{ $ilo['description'] ?? '' }}</td></tr>@endforeach
            </tbody></table>
        @else <p style="color:#888">No data available</p> @endif
    @endforeach
</div>

{{-- B-3 & B-4 --}}
<div class="section">
    <h2>B-3: Academic Standards</h2>
    @if(!empty($spec->academic_standards))<ol>@foreach($spec->academic_standards as $s)<li>{{ $s }}</li>@endforeach</ol>@else <p>—</p>@endif
    <h2>B-4: Benchmarks</h2>
    @if(!empty($spec->reference_points))<ol>@foreach($spec->reference_points as $r)<li>{{ $r }}</li>@endforeach</ol>@else <p>—</p>@endif
</div>

{{-- B-5: Program Structure --}}
<div class="section">
    <h2>B-5: Program Structure</h2>
    <p><strong>Program Duration:</strong> {{ $spec->program_duration ?? '—' }}</p>
    @if(!empty($spec->courses_distribution))
    <h3>Course Distribution Ratios</h3>
    <table><thead><tr><th>Type</th><th>Ratio</th></tr></thead><tbody>
        @foreach(['basic_science'=>'Basic Science','social'=>'Social','specialization'=>'Specialization','computer'=>'Computer','field_training'=>'Field Training'] as $k=>$l)
            @if(!empty($spec->courses_distribution[$k]))<tr><td>{{ $l }}</td><td>{{ $spec->courses_distribution[$k] }}%</td></tr>@endif
        @endforeach
    </tbody></table>
    @endif
    @if(!empty($spec->program_levels_data))
    <h3>Program Levels</h3>
    <table><thead><tr><th>Level</th><th>Required Credits</th></tr></thead><tbody>
        @foreach($spec->program_levels_data as $lv)<tr><td>{{ $lv['name']??'' }}</td><td>{{ $lv['credits']??'' }}</td></tr>@endforeach
    </tbody></table>
    @endif
</div>

{{-- B-6: Course Schedules --}}
<div class="section">
    <h2>B-6: Course Schedules</h2>
    @foreach(['required_courses_data'=>'Mandatory Courses','transitional_courses_data'=>'Transitional Courses','elective_courses_data'=>'Elective Courses'] as $field=>$title)
        @if(!empty($spec->$field))
        <h3>{{ $title }}</h3>
        <table><thead><tr><th>Code</th><th>Course Name</th><th>Credits</th><th>Lecture</th><th>Tutorial</th><th>Practical</th><th>Level</th><th>Semester</th></tr></thead><tbody>
            @foreach($spec->$field as $c)<tr><td>{{ $c['code']??'' }}</td><td>{{ $c['name']??'' }}</td><td>{{ $c['credits']??'' }}</td><td>{{ $c['theory']??'' }}</td><td>{{ $c['exercise']??'' }}</td><td>{{ $c['practical']??'' }}</td><td>{{ $c['level']??'' }}</td><td>{{ $c['semester']??'' }}</td></tr>@endforeach
        </tbody></table>
        @endif
    @endforeach
</div>

{{-- B-7 to B-11 --}}
@if(!empty($spec->course_contents_summary))
<div class="section"><h2>B-7: Course Contents</h2>
<table><thead><tr><th>Code</th><th>Course</th><th>Topics</th><th>Hours</th></tr></thead><tbody>
@foreach($spec->course_contents_summary as $c)<tr><td>{{ $c['code']??'' }}</td><td>{{ $c['name']??'' }}</td><td>{{ $c['topics']??'' }}</td><td>{{ $c['hours']??'' }}</td></tr>@endforeach
</tbody></table></div>
@endif

<div class="section"><h2>B-8: Admission Requirements</h2>
@if(!empty($spec->admission_requirements))<ol>@foreach($spec->admission_requirements as $a)<li>{{ $a }}</li>@endforeach</ol>@else<p>—</p>@endif</div>

<div class="section"><h2>B-9: Rules Governing Program Completion</h2>
@if(!empty($spec->completion_rules))<ol>@foreach($spec->completion_rules as $r)<li>{{ $r }}</li>@endforeach</ol>@else<p>—</p>@endif</div>

@if(!empty($spec->student_assessment_methods))
<div class="section"><h2>B-10: Student Assessment Methods and Rules</h2>
<table><thead><tr><th>Assessment Method</th><th>Measured Outcomes</th></tr></thead><tbody>
@foreach($spec->student_assessment_methods as $a)<tr><td>{{ $a['method']??'' }}</td><td>{{ $a['measures']??'' }}</td></tr>@endforeach
</tbody></table></div>
@endif

@if(!empty($spec->program_evaluation_summary))
<div class="section"><h2>B-11: Program Evaluation Methods</h2>
<table><thead><tr><th>Evaluator</th><th>Method</th><th>Sample</th></tr></thead><tbody>
@foreach($spec->program_evaluation_summary as $e)<tr><td>{{ $e['evaluator']??'' }}</td><td>{{ $e['method']??'' }}</td><td>{{ $e['sample']??'' }}</td></tr>@endforeach
</tbody></table></div>
@endif

@if(!empty($spec->skill_matrix_data))
<div class="section"><h2>B-12: Knowledge and Skills Matrix</h2>
<table><thead><tr><th>Course</th><th>Knowledge (A)</th><th>Intellectual (B)</th><th>Professional (C)</th><th>General (D)</th></tr></thead><tbody>
@foreach($spec->skill_matrix_data as $m)<tr><td>{{ $m['course']??'' }}</td><td>{{ $m['knowledge']??'' }}</td><td>{{ $m['intellectual']??'' }}</td><td>{{ $m['professional']??'' }}</td><td>{{ $m['general']??'' }}</td></tr>@endforeach
</tbody></table></div>
@endif

<div class="sig-box">
    <div><div class="line"></div><p><strong>{{ $spec->signatory_name ?? '' }}</strong></p><p>{{ $spec->signatory_title ?? '' }}</p></div>
    <div><div class="line"></div><p><strong>Date:</strong> {{ optional($spec->signatory_date)->format('Y/m/d') ?? now()->format('Y/m/d') }}</p></div>
</div>
</body>
</html>
