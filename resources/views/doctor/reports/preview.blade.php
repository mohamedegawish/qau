<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<title>Course Report: {{ $course->getTranslation('name','en') }}</title>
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
    <button onclick="window.print()" style="padding:10px 30px;font-size:14pt;background:#4F46E5;color:white;border:none;border-radius:6px;cursor:pointer;font-weight:700">Print Report</button>
</div>

<div class="header">
    <h1>Delta University for Science and Technology</h1>
    <p>Faculty of {{ $course->department->faculty->getTranslation('name','en') ?? '' }} — Department of {{ $course->department->getTranslation('name','en') }}</p>
    <h1 style="margin-top:10px">Course Report</h1>
    <p>Academic Year: {{ $report->academic_year ?? '—' }}</p>
</div>

<div class="section">
    <h2>1. Course Information and Statistics</h2>
    <table>
        <tr><td style="width:30%;font-weight:700">Course Name</td><td>{{ $course->getTranslation('name','en') }}</td></tr>
        <tr><td style="font-weight:700">Course Code</td><td>{{ $course->code }}</td></tr>
    </table>
    
    @php $stats = $report->student_statistics ?? []; @endphp
    <h3>Student Result Statistics:</h3>
    <ul>
        <li><strong>Number of Enrolled Students:</strong> {{ $stats['enrolled'] ?? '—' }}</li>
        <li><strong>Number of Students Attended:</strong> {{ $stats['attended'] ?? '—' }}</li>
        <li><strong>Number of Passed Students:</strong> {{ $stats['passed'] ?? '—' }}</li>
        <li><strong>Success Rate:</strong> {{ $stats['success_rate'] ?? '—' }}</li>
    </ul>
    
    <h3>Grade Distribution:</h3>
    <p style="white-space: pre-wrap;">{{ $stats['grades'] ?? '—' }}</p>
</div>

<div class="section">
    <h2>2. Course Effectiveness and Difficulties</h2>
    <h3>Achievement of learning objectives and outcomes:</h3>
    <p style="white-space: pre-wrap;">{{ $report->course_effectiveness ?? '—' }}</p>
    
    <h3>Difficulties and problems faced during course teaching:</h3>
    <p style="white-space: pre-wrap;">{{ $report->difficulties ?? '—' }}</p>
</div>

<div class="section">
    <h2>3. Development Proposals (Action Plan)</h2>
    @if(!empty($report->development_proposals))
    <table>
        <thead><tr><th>Proposed Action</th><th>Responsible</th><th>Timing</th></tr></thead>
        <tbody>
            @foreach($report->development_proposals as $item)
            @if(!empty($item['action']))
            <tr>
                <td>{{ $item['action'] ?? '' }}</td>
                <td>{{ $item['responsible'] ?? '' }}</td>
                <td>{{ $item['timing'] ?? '' }}</td>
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
    <h2>4. Student Evaluation and Survey</h2>
    <p style="white-space: pre-wrap;">{{ $report->student_evaluation_results ?? '—' }}</p>
</div>

<div class="sig-box">
    <div>
        <div class="line"></div>
        <p><strong>Course Professor:</strong><br>{{ $report->signatory_name ?? '—' }}</p>
    </div>
    <div>
        <div class="line"></div>
        <p><strong>Date:</strong><br>{{ optional($report->signatory_date)->format('Y/m/d') ?? '—' }}</p>
    </div>
</div>

</body>
</html>
