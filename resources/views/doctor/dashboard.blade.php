@extends('layouts.doctor')

@section('page_title', 'Home')

@section('doctor_content')
<div style="margin-bottom: 24px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;">Welcome Dr. {{ explode(' ', Auth::user()->name)[0] ?? Auth::user()->name }} 👋</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Here is a summary of your academic courses and their specifications status.</p>
</div>

@if(count($notifications) > 0)
<div style="margin-bottom: 24px;">
    @foreach($notifications as $notif)
        @php
            $bg = $notif['type'] == 'danger' ? '#FEE2E2' : '#FEF3C7';
            $border = $notif['type'] == 'danger' ? '#EF4444' : '#F59E0B';
            $text = $notif['type'] == 'danger' ? '#991B1B' : '#92400E';
            $icon = $notif['type'] == 'danger' ? '<i data-lucide="x-circle" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i>' : '⚠️';
        @endphp
        <div style="background: {{ $bg }}; border: 1px solid {{ $border }}; border-radius: 10px; padding: 14px 20px; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 20px;">{!! $icon !!}</span>
                <div>
                    <div style="font-weight: 700; color: {{ $text }};">{{ $notif['title'] }}</div>
                    <div style="font-size: 13px; color: {{ $text }}; opacity: 0.9;">{{ $notif['message'] }}</div>
                </div>
            </div>
            <a href="{{ $notif['link'] }}" style="background: white; color: {{ $text }}; border: 1px solid {{ $border }}; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600;">Update Now</a>
        </div>
    @endforeach
</div>
@endif

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #4F46E5;">
        <div style="color: #6B7280; font-size: 13px; margin-bottom: 4px; font-weight: 600;">Total Courses</div>
        <div style="font-size: 28px; font-weight: 700; color: #111827;">{{ $stats['total_assigned'] }}</div>
    </div>
    
    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #10B981;">
        <div style="color: #6B7280; font-size: 13px; margin-bottom: 4px; font-weight: 600;">Completed (Approved)</div>
        <div style="font-size: 28px; font-weight: 700; color: #111827;">{{ $stats['completed_specs'] }}</div>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #F59E0B;">
        <div style="color: #6B7280; font-size: 13px; margin-bottom: 4px; font-weight: 600;">Under Review</div>
        <div style="font-size: 28px; font-weight: 700; color: #111827;">{{ $stats['under_review_specs'] }}</div>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #6B7280;">
        <div style="color: #6B7280; font-size: 13px; margin-bottom: 4px; font-weight: 600;">Drafts (Not Submitted)</div>
        <div style="font-size: 28px; font-weight: 700; color: #111827;">{{ $stats['draft_specs'] }}</div>
    </div>
</div>

<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0; font-size: 16px; color: #111827;">Your Assigned Courses</h3>
        <a href="{{ route('doctor.courses.index') }}" style="font-size: 13px; color: #4F46E5; text-decoration: none; font-weight: 600;">View All</a>
    </div>
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #F9FAFB; text-align: left; border-bottom: 1px solid #E5E7EB;">
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Course</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Program/Department</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Spec Status</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myCourses as $course)
                <tr style="border-bottom: 1px solid #F3F4F6;">
                    <td style="padding: 14px 20px;">
                        <div style="font-weight: 700; color: #111827;">{{ $course->code }} - {{ $course->getTranslation('name','en') }}</div>
                        <div style="font-size: 12px; color: #6B7280; margin-top: 2px;">{{ $course->credits }} units ({{ $course->course_type ?? '' }})</div>
                    </td>
                    <td style="padding: 14px 20px;">
                        <div style="font-size: 14px; color: #374151;">{{ $course->department->getTranslation('name','en') }}</div>
                        <div style="font-size: 12px; color: #9CA3AF;">{{ $course->department->faculty->getTranslation('name','en') ?? '' }}</div>
                    </td>
                    <td style="padding: 14px 20px;">
                        @php
                            $status = optional($course->courseSpecification)->status ?? 'not_started';
                            $badges = [
                                'not_started'  => '<span style="background:#F3F4F6;color:#4B5563;padding:4px 10px;border-radius:99px;font-size:12px;font-weight:600;">Not Started</span>',
                                'draft'        => '<span style="background:#E0E7FF;color:#4338CA;padding:4px 10px;border-radius:99px;font-size:12px;font-weight:600;">Draft</span>',
                                'under_review' => '<span style="background:#FEF3C7;color:#D97706;padding:4px 10px;border-radius:99px;font-size:12px;font-weight:600;">Under Review</span>',
                                'approved'     => '<span style="background:#D1FAE5;color:#059669;padding:4px 10px;border-radius:99px;font-size:12px;font-weight:600;">Approved</span>',
                                'rejected'     => '<span style="background:#FEE2E2;color:#DC2626;padding:4px 10px;border-radius:99px;font-size:12px;font-weight:600;">Rejected</span>',
                            ];
                        @endphp
                        {!! $badges[$status] !!}
                    </td>
                    <td style="padding: 14px 20px;">
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('doctor.specifications.show', $course) }}" style="background: #EEF2FF; color: #4F46E5; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">Course Spec</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 40px; color: #6B7280;">No courses assigned to you currently.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
