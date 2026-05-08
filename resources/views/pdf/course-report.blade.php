<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 20mm; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 11px; color: #111; direction: ltr; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { font-size: 16px; margin-bottom: 4px; }
        .header h2 { font-size: 14px; margin-bottom: 4px; }
        .form-title { background: #f0f0f0; padding: 10px; font-size: 14px; font-weight: bold; text-align: center; margin: 15px 0; border: 1px solid #333; }
        .section { margin-bottom: 15px; }
        .section-title { background: #e8e8e8; padding: 5px 10px; font-weight: bold; font-size: 12px; border: 1px solid #333; margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; table-layout: fixed; }
        table th, table td { border: 1px solid #333; padding: 5px 8px; text-align: left; word-wrap: break-word; }
        table th { background: #f5f5f5; font-weight: bold; }
        .stat-box { display: inline-block; width: 23%; border: 1px solid #333; padding: 5px; margin-right: 1%; text-align: center; }
        .sub-section-title { font-weight: bold; margin: 10px 0 5px; text-decoration: underline; }
    </style>
</head>
<body>

<div class="header">
    @if($university)<h1>{{ $university->getTranslation('name', 'en') ?? $university->name }}</h1>@endif
    @if($faculty)<h2>{{ $faculty->getTranslation('name', 'en') ?? $faculty->name }}</h2>@endif
    @if($department)<h3>Department: {{ $department->getTranslation('name', 'en') ?? $department->name }}</h3>@endif
</div>

<div class="form-title">Form (16) - Course Report</div>

<div class="section">
    <div class="section-title">A - Basic Information</div>
    <table>
        <tr>
            <th style="width: 25%;">Course Name & Code</th>
            <td style="width: 25%;">{{ $course->code }} - {{ $course->getTranslation('name', 'en') }}</td>
            <th style="width: 25%;">Specialization</th>
            <td style="width: 25%;">{{ $report->basic_info['specialization'] ?? '' }}</td>
        </tr>
        <tr>
            <th>Level</th>
            <td>{{ $report->basic_info['level'] ?? '' }}</td>
            <th>Academic Year</th>
            <td>{{ $report->academic_year }}</td>
        </tr>
        <tr>
            <th>Exams Committee</th>
            <td>{{ $report->basic_info['committee'] ?? '' }}</td>
            <th>External Examiner</th>
            <td>{{ ($report->basic_info['external_examiner'] ?? '') == 'available' ? 'Available' : 'Not Available' }}</td>
        </tr>
        <tr>
            <th>Number of Lecturers</th>
            <td colspan="3">{{ $report->basic_info['lecturers_count'] ?? '' }}</td>
        </tr>
    </table>
</div>

<div class="section">
    <div class="section-title">B - Specialized Information</div>
    <div class="sub-section-title">1. Student Statistics:</div>
    <table>
        <tr>
            <th>Enrolled Students</th>
            <td>{{ $report->student_statistics['enrolled'] ?? 0 }}</td>
            <th>Attended Students</th>
            <td>{{ $report->student_statistics['attended'] ?? 0 }}</td>
        </tr>
        <tr>
            <th>Passed Students</th>
            <td>{{ $report->student_statistics['passed'] ?? 0 }}</td>
            <th>Failed Students</th>
            <td>{{ $report->student_statistics['failed'] ?? 0 }}</td>
        </tr>
    </table>
    <p><strong>Grade Distribution (Percentage):</strong></p>
    <table>
        <tr>
            <th>Excellent</th><td>{{ $report->student_statistics['grades']['excellent'] ?? 0 }} %</td>
            <th>Very Good</th><td>{{ $report->student_statistics['grades']['very_good'] ?? 0 }} %</td>
        </tr>
        <tr>
            <th>Good</th><td>{{ $report->student_statistics['grades']['good'] ?? 0 }} %</td>
            <th>Pass</th><td>{{ $report->student_statistics['grades']['pass'] ?? 0 }} %</td>
        </tr>
    </table>

    <div class="sub-section-title">2. Course Teaching:</div>
    @if(isset($report->teaching_info['topics']))
    <table>
        <thead>
            <tr>
                <th style="width: 80%;">Topic</th>
                <th style="width: 20%;">Taught</th>
            </tr>
        </thead>
        <tbody>
            @foreach($report->teaching_info['topics'] as $topic)
            <tr>
                <td>{{ $topic['topic'] }}</td>
                <td style="text-align: center;">{{ ($topic['taught'] ?? false) ? 'Yes' : 'No' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
    <p><strong>Completion Rate of Basic Content:</strong> {{ $report->teaching_info['completion'] ?? 0 }} %</p>
    <p><strong>Teaching and Learning Methods:</strong> {{ $report->teaching_info['methods'] ?? '' }}</p>
    <p><strong>Assessment Method:</strong> {{ $report->teaching_info['assessment'] ?? '' }}</p>
</div>

<div class="section">
    <div class="section-title">3. Teaching Resources</div>
    <p><strong>Scientific References:</strong> {{ ($report->resources_info['references'] ?? '') == 'available' ? 'Available' : (($report->resources_info['references'] ?? '') == 'limited' ? 'Limited' : 'Not Available') }}</p>
    <p><strong>Teaching Aids:</strong> {{ ($report->resources_info['aid'] ?? '') == 'available' ? 'Available' : (($report->resources_info['aid'] ?? '') == 'limited' ? 'Limited' : 'Not Available') }}</p>
    <p><strong>Supplies and Materials:</strong> {{ ($report->resources_info['materials'] ?? '') == 'available' ? 'Available' : (($report->resources_info['materials'] ?? '') == 'limited' ? 'Limited' : 'Not Available') }}</p>
</div>

<div class="section">
    <div class="section-title">4-7. Evaluation and Comments</div>
    <p><strong>4. Administrative and Organizational Constraints:</strong> {{ $report->admin_constraints }}</p>
    <p><strong>5. Student Evaluation Results:</strong> {{ $report->student_evaluation_results }}</p>
    <p><strong>6. Course Improvement Proposals:</strong> {{ $report->improvement_proposals }}</p>
    <p><strong>7. External Reviewers Comments:</strong> {{ $report->external_reviewer_comments }}</p>
</div>

<div class="section">
    <div class="section-title">8-9. Previous Development Proposals</div>
    <p><strong>8. What was implemented:</strong> {{ $report->development_implementation['implemented'] ?? '' }}</p>
    <p><strong>9. What was NOT implemented and reasons:</strong> {{ $report->development_implementation['not_implemented'] ?? '' }}</p>
</div>

<div class="section">
    <div class="section-title">10. Development Plan for Next Year</div>
    @if(isset($report->action_plan))
    <table>
        <thead>
            <tr>
                <th>Development Area</th>
                <th>Description</th>
                <th>Timing</th>
                <th>Responsible</th>
            </tr>
        </thead>
        <tbody>
            @foreach($report->action_plan as $plan)
            <tr>
                <td>{{ $plan['area'] }}</td>
                <td>{{ $plan['action'] }}</td>
                <td>{{ $plan['timing'] }}</td>
                <td>{{ $plan['responsible'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

<div style="margin-top: 30px; text-align: right; padding-right: 50px;">
    <p><strong>Course Coordinator:</strong> {{ $report->signatory_name }}</p>
    <p><strong>Signature:</strong> .............................</p>
    <p><strong>Date:</strong> {{ $report->signatory_date?->format('Y/m/d') }}</p>
</div>

</body>
</html>
