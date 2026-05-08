@extends('layouts.doctor')

@section('page_title', 'Course Specifications')

@section('doctor_content')
<div style="margin-bottom: 24px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;">Academic Course Specifications</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">List of courses assigned to you to create and manage their specifications.</p>
</div>

<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                <th style="padding: 14px 20px; font-size: 13px; color: #374151; font-weight: 600;">Course Code & Name</th>
                <th style="padding: 14px 20px; font-size: 13px; color: #374151; font-weight: 600;">Department / Faculty</th>
                <th style="padding: 14px 20px; font-size: 13px; color: #374151; font-weight: 600;">Spec Status</th>
                <th style="padding: 14px 20px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($myCourses as $course)
            <tr style="border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                <td style="padding: 16px 20px;">
                    <div style="font-weight: 700; color: #111827; font-size: 15px;">{{ $course->code }} - {{ $course->getTranslation('name','en') }}</div>
                    <div style="font-size: 12px; color: #6B7280; margin-top: 4px;">{{ $course->credits }} Credits</div>
                </td>
                <td style="padding: 16px 20px;">
                    <div style="font-size: 14px; color: #374151; font-weight: 600;">{{ $course->department->getTranslation('name','en') }}</div>
                    <div style="font-size: 12px; color: #9CA3AF;">{{ $course->department->faculty->getTranslation('name','en') ?? '' }}</div>
                </td>
                <td style="padding: 16px 20px;">
                    @php
                        $status = optional($course->courseSpecification)->status ?? 'not_started';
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
                    <div style="display: flex; gap: 10px;">
                        <a href="{{ route('doctor.specifications.show', $course) }}" style="background: #EEF2FF; color: #4F46E5; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 700; transition: background 0.2s;" onmouseover="this.style.background='#E0E7FF'" onmouseout="this.style.background='#EEF2FF'">
                            <i data-lucide="edit" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i> Manage Spec
                        </a>
                        @if($status !== 'not_started' && $status !== 'draft')
                        <a href="{{ route('doctor.specifications.preview', $course) }}" target="_blank" style="background: #F3F4F6; color: #374151; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 700;">
                            Preview
                        </a>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 60px; color: #6B7280;">
                    <div style="font-size: 40px; margin-bottom: 16px;"><i data-lucide="book-open" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i></div>
                    <div style="font-size: 16px;">No courses assigned to you yet.</div>
                    <p style="font-size: 13px; margin-top: 8px;">Courses are assigned by the Department Head.</p>
                </td>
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
