<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<title>Course Specification: {{ $course->getTranslation('name','en') }}</title>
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
.section{margin-bottom:15px;page-break-inside:avoid}
.sig-box{margin-top:40px;display:flex;justify-content:space-between}
.sig-box div{text-align:center;width:40%}
.sig-box .line{border-bottom:1px solid #333;margin-top:40px;margin-bottom:5px}
ol,ul{margin:5px 20px;font-size:11pt}
.no-print{margin:15px 0;text-align:center;padding:10px;background:#EEF2FF;border-radius:8px;}
@media print{
    .no-print{display:none!important}
    body{padding:0}
    @page{margin:15mm}
}
</style>
</head>
<body>
<div class="no-print">
    <button onclick="window.print()" style="padding:10px 30px;font-size:14pt;background:#4F46E5;color:white;border:none;border-radius:6px;cursor:pointer;font-weight:700">Print Specification</button>
</div>

<div class="header">
    <h1>Delta University for Science and Technology</h1>
    <p>Faculty of {{ $course->department->faculty->getTranslation('name','en') ?? '' }} — Department of {{ $course->department->getTranslation('name','en') }}</p>
    <h1 style="margin-top:10px">Course Specification</h1>
    <p>Academic Year: {{ $spec->academic_year ?? '—' }}</p>
</div>

<div class="section">
    <h2>1. Basic Information</h2>
    <table>
        <tr><td style="width:30%;font-weight:700">Course Name</td><td>{{ $course->getTranslation('name','en') }}</td></tr>
        <tr><td style="font-weight:700">Course Code</td><td>{{ $course->code }}</td></tr>
        <tr><td style="font-weight:700">Competent Department</td><td>{{ $course->department->getTranslation('name','en') }}</td></tr>
    </table>
    
    @php $basic = $spec->basic_info ?? []; @endphp
    <h3>Weekly Hours:</h3>
    <ul>
        <li>Lecture: {{ $basic['lectures'] ?? 0 }}</li>
        <li>Practical: {{ $basic['practical'] ?? 0 }}</li>
        <li>Tutorials: {{ $basic['tutorials'] ?? 0 }}</li>
    </ul>
    
    <h3>Course Objectives:</h3>
    <p>{{ $spec->course_objectives ?? '—' }}</p>
</div>

<div class="section">
    <h2>2. Intended Learning Outcomes (ILOs)</h2>
    @php
        $cats = [
            'ilos_knowledge' => 'A- Knowledge and Understanding',
            'ilos_intellectual' => 'B- Intellectual Abilities',
            'ilos_professional' => 'C- Professional and Practical Skills',
            'ilos_general' => 'D- General Skills',
        ];
    @endphp
    
    @foreach($cats as $key => $title)
        <h3>{{ $title }}</h3>
        @if(!empty($spec->{$key}))
            <ul>
                @foreach($spec->{$key} as $item)
                    @if(!empty($item['desc']))
                        <li><strong>{{ $item['code'] ?? '' }}:</strong> {{ $item['desc'] }}</li>
                    @endif
                @endforeach
            </ul>
        @else
            <p>—</p>
        @endif
    @endforeach
</div>

<div class="section">
    <h2>3. Course Content</h2>
    @if(!empty($spec->course_content))
    <table>
        <thead><tr><th>No.</th><th>Topic</th><th>Contact hrs</th><th>Lectures</th><th>Prac/Tut</th></tr></thead>
        <tbody>
            @foreach($spec->course_content as $idx => $item)
            @if(!empty($item['topic']))
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td>{{ $item['topic'] ?? '' }}</td>
                <td>{{ $item['contact_hours'] ?? $item['lec_hours'] ?? '' }}</td>
                <td>{{ $item['lectures'] ?? '' }}</td>
                <td>{{ $item['practical'] ?? $item['prac_hours'] ?? '' }}</td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
    @else
    <p>—</p>
    @endif
</div>

<div class="section">
    <h2>4. Teaching and Learning Methods</h2>
    @if(!empty($spec->teaching_methods))
    <ul>
        @foreach($spec->teaching_methods as $item)
            @if(!empty($item['method']))
            <li>{{ $item['method'] }}</li>
            @endif
        @endforeach
    </ul>
    @else<p>—</p>@endif
</div>

<div class="section">
    <h2>5. Student Assessment</h2>
    <h3>a. Methods &amp; ILOs</h3>
    @if(!empty($spec->assessment_methods))
    <table>
        <thead><tr><th>Method</th><th>ILOs</th></tr></thead>
        <tbody>
            @foreach($spec->assessment_methods as $item)
            @if(!empty($item['method']) || !empty($item['ilos']))
            <tr>
                <td>{{ $item['method'] ?? '' }}</td>
                <td>{{ \App\Models\CourseSpecification::formatIloCellForDisplay($item['ilos'] ?? []) }}</td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
    @else<p>—</p>@endif
    <h3>b. Schedule</h3>
    @if(!empty($spec->assessment_schedule))
    <table>
        <thead><tr><th>Method</th><th>Timing</th></tr></thead>
        <tbody>
            @foreach($spec->assessment_schedule as $item)
            <tr><td>{{ $item['method'] ?? '' }}</td><td>{{ $item['week'] ?? '' }}</td></tr>
            @endforeach
        </tbody>
    </table>
    @else<p>—</p>@endif
    <h3>c. Weighting</h3>
    @if(!empty($spec->assessment_weighting))
    <table>
        <thead><tr><th>Method</th><th>Weight %</th></tr></thead>
        <tbody>
            @foreach($spec->assessment_weighting as $item)
            <tr><td>{{ $item['method'] ?? '' }}</td><td>{{ $item['weight'] ?? '' }}</td></tr>
            @endforeach
        </tbody>
    </table>
    @else<p>—</p>@endif
</div>

<div class="section">
    <h2>6. Matrix of Learning and Skills</h2>
    @if(!empty($spec->skills_matrix))
    <table>
        <thead>
            <tr>
                <th>Content</th>
                <th>Week</th>
                <th>Knowledge (A)</th>
                <th>Intellectual (B)</th>
                <th>Professional (C)</th>
                <th>General (D)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($spec->skills_matrix as $item)
            @if(!empty($item['content']) || !empty($item['week']))
            <tr>
                <td>{{ $item['content'] ?? '' }}</td>
                <td>{{ $item['week'] ?? '' }}</td>
                <td>{{ \App\Models\CourseSpecification::formatIloCellForDisplay($item['knowledge'] ?? []) }}</td>
                <td>{{ \App\Models\CourseSpecification::formatIloCellForDisplay($item['intellectual'] ?? []) }}</td>
                <td>{{ \App\Models\CourseSpecification::formatIloCellForDisplay($item['professional'] ?? []) }}</td>
                <td>{{ \App\Models\CourseSpecification::formatIloCellForDisplay($item['general'] ?? []) }}</td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
    @else<p>—</p>@endif
</div>

<div class="section">
    <h2>7. List of References</h2>
    @if(!empty($spec->reference_items))
    <table>
        <thead><tr><th>Citation</th><th>Type</th></tr></thead>
        <tbody>
            @foreach($spec->reference_items as $ref)
            <tr>
                <td>{{ $ref['citation'] ?? '' }}</td>
                <td>{{ $ref['ref_type'] ?? '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
    @if(!empty($spec->references))
    <p style="white-space: pre-wrap; margin-top:10px;">{{ $spec->references }}</p>
    @elseif(empty($spec->reference_items))
    <p>—</p>
    @endif
</div>

<div class="sig-box">
    <div>
        <div class="line"></div>
        <p><strong>Course Professor:</strong><br>{{ $spec->signatory_name ?? '—' }}</p>
    </div>
    <div>
        <div class="line"></div>
        <p><strong>Date:</strong><br>{{ optional($spec->signatory_date)->format('Y/m/d') ?? '—' }}</p>
    </div>
</div>

</body>
</html>
