<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<title>Form No. (15) — Program Report</title>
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
.header h1{margin:8px 0 3px}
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
    <a href="{{ route('dh.reports.show',$program) }}" style="padding:10px 30px;font-size:14pt;background:#f1f5f9;border:none;border-radius:6px;text-decoration:none;color:#333;margin-left:10px">Go Back</a>
</div>

<div class="header">
    <h1>Delta University for Science and Technology</h1>
    <p>Faculty of {{ $program->department->faculty->getTranslation('name','en') ?? '' }} — Department of {{ $program->department->getTranslation('name','en') }}</p>
    <h1 style="margin-top:10px">Form No. (15)<br>Academic Program Report</h1>
    <p>Academic Year: {{ $report->academic_year ?? '—' }}</p>
</div>

<div class="section">
    <h2>A- Basic Information</h2>
    <table>
        <tr><td style="width:30%;font-weight:700">Program Name</td><td>{{ $program->getTranslation('name','en') }}</td></tr>
        <tr><td style="font-weight:700">Specialization</td><td>{{ $program->department->getTranslation('name','en') }}</td></tr>
        <tr><td style="font-weight:700">Duration / Credits</td><td>{{ $report->duration ?? '—' }} / {{ $report->credit_hours ?? '—' }} hours</td></tr>
    </table>
    <h3>Basis for forming examiners' committees</h3>
    @if(!empty($report->examiners_committee_basis))<ul>@foreach($report->examiners_committee_basis as $b)<li>{{ $b }}</li>@endforeach</ul>@else<p>—</p>@endif
    <h3>External examiner system</h3>
    @if(!empty($report->external_examiner_system))<ul>@foreach($report->external_examiner_system as $e)<li>{{ $e }}</li>@endforeach</ul>@else<p>—</p>@endif
</div>

<div class="section">
    <h2>B-1: Statistics</h2>
    @php $stats = $report->statistics_data ?? []; @endphp
    <ul>
        <li><strong>Number of Enrolled Students:</strong> {{ $stats['students_enrolled'] ?? '—' }}</li>
        <li><strong>Number of Passed Students:</strong> {{ $stats['students_passed'] ?? '—' }}</li>
        <li><strong>Success Rate:</strong> {{ $stats['success_rate'] ?? '—' }}</li>
        <li><strong>Enrollment Trend:</strong> {{ $stats['enrollment_trend'] ?? '—' }}</li>
    </ul>
    <h3>Exam Results</h3>
    <p>{{ $stats['exam_results'] ?? '—' }}</p>
    <h3>Grade Distribution</h3>
    <p>{{ $stats['grades_distribution'] ?? '—' }}</p>
</div>

<div class="section">
    <h2>B-2: Academic Standards and Outcomes</h2>
    @php $stds = $report->academic_standards_data ?? []; @endphp
    <h3>Reference Academic Standards</h3><p>{{ $stds['reference_standards'] ?? '—' }}</p>
    <h3>Outcome Achievement Extent</h3>
    <ul>
        <li><strong>Information and Concepts:</strong> {{ $stds['knowledge'] ?? '—' }}</li>
        <li><strong>Professional Skills:</strong> {{ $stds['professional'] ?? '—' }}</li>
        <li><strong>General Skills:</strong> {{ $stds['general'] ?? '—' }}</li>
    </ul>
    <h3>Systems</h3>
    <ul>
        <li><strong>Student Support:</strong> {{ $stds['student_support'] ?? '—' }}</li>
        <li><strong>Program Guide:</strong> {{ $stds['program_guide'] ?? '—' }}</li>
        <li><strong>Review System:</strong> {{ $stds['review_system'] ?? '—' }}</li>
    </ul>
</div>

<div class="section">
    <h2>B-3: Student Assessment</h2>
    @php $assess = $report->student_assessment_data ?? []; @endphp
    <ul>
        <li><strong>Assessment Tools:</strong> {{ $assess['tools'] ?? '—' }}</li>
        <li><strong>Timings:</strong> {{ $assess['timings'] ?? '—' }}</li>
        <li><strong>External Reviewer Comments:</strong> {{ $assess['external_reviewer'] ?? '—' }}</li>
    </ul>
</div>

<div class="section">
    <h2>B-4: Learning Resources</h2>
    @php $res = $report->learning_resources_data ?? []; @endphp
    <ul>
        <li><strong>Faculty Ratio:</strong> {{ $res['faculty_ratio'] ?? '—' }}</li>
        <li><strong>Library:</strong> {{ $res['library'] ?? '—' }}</li>
        <li><strong>Labs:</strong> {{ $res['labs'] ?? '—' }}</li>
        <li><strong>Computers and IT:</strong> {{ $res['it'] ?? '—' }}</li>
        <li><strong>Collaboration with Labor Market:</strong> {{ $res['labor_market'] ?? '—' }}</li>
    </ul>
</div>

<div class="section">
    <h2>B-5: Quality Management and Development</h2>
    @php $qm = $report->quality_management_data ?? []; @endphp
    <ul>
        <li><strong>Administrative System Effectiveness:</strong> {{ $qm['admin_system'] ?? '—' }}</li>
        <li><strong>Weaknesses:</strong> {{ $qm['weaknesses'] ?? '—' }}</li>
        <li><strong>Strengths:</strong> {{ $qm['strengths'] ?? '—' }}</li>
        <li><strong>Student Feedback:</strong> {{ $qm['student_feedback'] ?? '—' }}</li>
        <li><strong>Employers Feedback:</strong> {{ $qm['other_feedback'] ?? '—' }}</li>
    </ul>
</div>

<div class="section">
    <h2>B-6: Program Development Proposals (Action Plan)</h2>
    @if(!empty($report->development_proposals_data))
    <table>
        <thead><tr><th>Development Area</th><th>Proposal / Action</th><th>Responsible</th><th>Timing</th></tr></thead>
        <tbody>
        @foreach($report->development_proposals_data as $p)
            <tr><td>{{ $p['area']??'' }}</td><td>{{ $p['proposal']??'' }}</td><td>{{ $p['responsible']??'' }}</td><td>{{ $p['timing']??'' }}</td></tr>
        @endforeach
        </tbody>
    </table>
    @else<p>No proposals recorded.</p>@endif
</div>

<div class="sig-box">
    <div><div class="line"></div><p><strong>Person responsible for program implementation:</strong><br>{{ $report->signatory_name ?? '' }}</p></div>
    <div><div class="line"></div><p><strong>Date:</strong><br>{{ optional($report->signatory_date)->format('Y/m/d') ?? now()->format('Y/m/d') }}</p></div>
</div>
</body>
</html>
