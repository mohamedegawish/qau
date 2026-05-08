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
        .signature { margin-top: 40px; border-top: 1px solid #333; padding-top: 12px; }
        p { margin-bottom: 6px; }
    </style>
</head>
<body>

<div class="header">
    @if($university)<h1>{{ $university->getTranslation('name', 'en') ?? $university->name }}</h1>@endif
    @if($faculty)<h2>{{ $faculty->getTranslation('name', 'en') ?? $faculty->name }}</h2>@endif
    @if($department)<h3>Department: {{ $department->getTranslation('name', 'en') ?? $department->name }}</h3>@endif
</div>

<div class="form-title">Form No. (12)<br>Course Specification</div>

<div class="section">
    <div class="section-title">1- Course Data</div>
    <table>
        <tr>
            <th style="width: 20%;">Code:</th><td style="width: 30%;">{{ $course->code ?? '' }}</td>
            <th style="width: 20%;">Course Name:</th><td style="width: 30%;">{{ $course->getTranslation('name', 'en') ?? '' }}</td>
        </tr>
        <tr>
            <th>Level:</th><td>{{ $spec->academic_year ?? '' }}</td>
            <th>Specialization:</th><td>{{ $department->getTranslation('name', 'en') ?? '' }}</td>
        </tr>
        <tr>
            <th>Credit Hours:</th>
            <td colspan="3">
                @php $basicInfo = $spec->basic_info ?? []; @endphp
                Lecture: {{ $basicInfo['lectures'] ?? 0 }} &nbsp;|&nbsp;
                Practical: {{ $basicInfo['practical'] ?? 0 }} &nbsp;|&nbsp;
                Tutorial: {{ $basicInfo['tutorials'] ?? 0 }}
            </td>
        </tr>
    </table>
</div>

<div class="section">
    <div class="section-title">2- Course Objective</div>
    <p>{{ $spec->course_objectives ?? 'N/A' }}</p>
</div>

<div class="section">
    <div class="section-title">3- Targeted Learning Outcomes</div>
    
    @foreach(['ilos_knowledge' => 'a- Knowledge and Understanding', 'ilos_intellectual' => 'b- Intellectual Skills', 'ilos_professional' => 'c- Professional Skills', 'ilos_general' => 'd- General Skills'] as $field => $label)
        @if($spec->$field && count($spec->$field))
            <h4 style="font-size: 12px; margin-top: 8px; margin-bottom: 4px;">{{ $label }}</h4>
            <table>
                <thead><tr><th style="width: 15%;">Code</th><th>Description</th></tr></thead>
                <tbody>
                    @foreach($spec->$field as $ilo)
                        <tr><td>{{ $ilo['code'] ?? '' }}</td><td>{{ $ilo['desc'] ?? '' }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endforeach
</div>

<div class="section">
    <div class="section-title">4- Course Content</div>
    @if($spec->course_content && count($spec->course_content))
    <table>
        <thead>
            <tr>
                <th>Week</th>
                <th>Topic</th>
                <th>Lecture Hours</th>
                <th>Practical Hours</th>
            </tr>
        </thead>
        <tbody>
            @foreach($spec->course_content as $content)
                <tr>
                    <td>{{ $content['week'] ?? '' }}</td>
                    <td>{{ $content['topic'] ?? '' }}</td>
                    <td>{{ $content['lec_hours'] ?? '' }}</td>
                    <td>{{ $content['prac_hours'] ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p>No content added.</p>
    @endif
</div>

<div class="section">
    <div class="section-title">5- Teaching and Learning Methods</div>
    @if($spec->teaching_methods && count($spec->teaching_methods))
    <ul>
        @foreach($spec->teaching_methods as $method)
            <li>{{ $method['method'] ?? '' }} @if(!empty($method['used'])) - {{ $method['used'] }} @endif</li>
        @endforeach
    </ul>
    @else
        <p>N/A</p>
    @endif
</div>

<div class="section">
    <div class="section-title">6- Teaching and Learning Methods for Students with Limited Abilities</div>
    <p>{{ $spec->teaching_methods_limited ?? 'N/A' }}</p>
</div>

<div class="section">
    <div class="section-title">7- Student Assessment</div>
    @if($spec->assessment_methods && count($spec->assessment_methods))
    <table>
        <thead>
            <tr>
                <th>Assessment Methods</th>
                <th>Timing</th>
                <th>Weight (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($spec->assessment_methods as $assessment)
                <tr>
                    <td>{{ $assessment['method'] ?? '' }}</td>
                    <td>{{ $assessment['week'] ?? '' }}</td>
                    <td>{{ $assessment['weight'] ?? '' }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p>N/A</p>
    @endif
</div>

<div class="section">
    <div class="section-title">8- List of Books and References</div>
    <p style="white-space: pre-wrap;">{{ $spec->references ?? 'N/A' }}</p>
</div>

<div class="section">
    <div class="section-title">9- Knowledge and Skills Matrix</div>
    @if($spec->skills_matrix && count($spec->skills_matrix))
    <table>
        <thead>
            <tr>
                <th>Course Content</th>
                <th>Knowledge</th>
                <th>Intellectual</th>
                <th>Professional</th>
                <th>General</th>
            </tr>
        </thead>
        <tbody>
            @foreach($spec->skills_matrix as $skill)
                <tr>
                    <td>{{ $skill['content'] ?? '' }}</td>
                    <td>{{ $skill['knowledge'] ?? '' }}</td>
                    <td>{{ $skill['intellectual'] ?? '' }}</td>
                    <td>{{ $skill['professional'] ?? '' }}</td>
                    <td>{{ $skill['general'] ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p>No matrix added.</p>
    @endif
</div>

<div class="signature">
    <table>
        <tr>
            <th style="width: 25%; border: none; background: none; text-align: left;">Course Professor:</th>
            <td style="width: 25%; border: none;">{{ $spec->signatory_name ?? '' }}</td>
            <th style="width: 25%; border: none; background: none; text-align: left;">Department Head:</th>
            <td style="width: 25%; border: none;"></td>
        </tr>
        <tr>
            <th style="width: 25%; border: none; background: none; text-align: left;">Signature:</th>
            <td style="width: 25%; border: none;">_______________________</td>
            <th style="width: 25%; border: none; background: none; text-align: left;">Signature:</th>
            <td style="width: 25%; border: none;">_______________________</td>
        </tr>
    </table>
</div>

</body>
</html>
