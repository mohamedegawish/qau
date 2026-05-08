@extends('layouts.doctor')

@section('page_title', 'Course Reports')

@section('doctor_content')
<div style="margin-bottom: 24px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;">Academic Course Reports</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Write and evaluate course reports at the end of each semester.</p>
</div>

@if(session('success'))
    <div style="background: #D1FAE5; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #34D399;">
        {{ session('success') }}
    </div>
@endif

<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                <th style="padding: 14px 20px; font-size: 13px; color: #374151; font-weight: 600;">Course</th>
                <th style="padding: 14px 20px; font-size: 13px; color: #374151; font-weight: 600;">Latest Report (Year)</th>
                <th style="padding: 14px 20px; font-size: 13px; color: #374151; font-weight: 600;">Report Status</th>
                <th style="padding: 14px 20px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($myCourses as $course)
            @php $latestReport = $course->courseReports->first(); @endphp
            <tr style="border-bottom: 1px solid #F3F4F6;">
                <td style="padding: 16px 20px;">
                    <div style="font-weight: 700; color: #111827;">{{ $course->code }} - {{ $course->getTranslation('name','en') }}</div>
                    <div style="font-size: 12px; color: #6B7280; margin-top: 2px;">{{ $course->department->getTranslation('name','en') }}</div>
                </td>
                <td style="padding: 16px 20px; font-size: 14px; color: #374151;">
                    {{ $latestReport ? $latestReport->academic_year : 'No reports added' }}
                </td>
                <td style="padding: 16px 20px;">
                    @php
                        $status = $latestReport ? $latestReport->status : 'not_started';
                        $badges = [
                            'not_started'  => '<span style="background:#F3F4F6;color:#4B5563;padding:6px 12px;border-radius:99px;font-size:12px;font-weight:700;">Not Started</span>',
                            'draft'        => '<span style="background:#E0E7FF;color:#4338CA;padding:6px 12px;border-radius:99px;font-size:12px;font-weight:700;">Draft</span>',
                            'under_review' => '<span style="background:#FEF3C7;color:#D97706;padding:6px 12px;border-radius:99px;font-size:12px;font-weight:700;">Under Review</span>',
                            'approved'     => '<span style="background:#D1FAE5;color:#059669;padding:6px 12px;border-radius:99px;font-size:12px;font-weight:700;">Approved</span>',
                            'rejected'     => '<span style="background:#FEE2E2;color:#DC2626;padding:6px 12px;border-radius:99px;font-size:12px;font-weight:700;">Rejected</span>',
                        ];
                    @endphp
                    {!! $badges[$status] !!}
                </td>
                <td style="padding: 16px 20px;">
                    <a href="{{ route('doctor.reports.show', $course) }}" style="background: #EEF2FF; color: #4F46E5; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 700;">
                        {{ $latestReport ? 'Edit Report' : 'Create Report' }}
                    </a>
                    @if($latestReport && $latestReport->status !== 'draft')
                    <a href="{{ route('doctor.reports.preview', $course) }}" target="_blank" style="background: #F3F4F6; color: #374151; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 700; margin-right: 5px;">
                        Preview
                    </a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 60px; color: #6B7280;">No courses assigned to you.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($myCourses->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid #E5E7EB;">
        {{ $myCourses->links() }}
    </div>
    @endif
</div>
@endsection
