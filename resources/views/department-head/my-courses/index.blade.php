@extends('layouts.department-head')

@section('dh_content')
<div style="margin-bottom: 20px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;"><i data-lucide="book" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> My Personal Courses (as Doctor)</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Courses assigned to you as a course professor — you can create specifications and reports for each course.</p>
</div>

@if(session('success'))
    <div style="background: #D1FAE5; color: #065F46; padding: 14px 18px; border-radius: 8px; margin: 16px 0; border-left: 4px solid #10B981;">{{ session('success') }}</div>
@endif

{{-- Stats Row --}}
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px;">
    <div style="background: white; border-radius: 10px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); text-align: center;">
        <div style="font-size: 28px; font-weight: 700; color: #4F46E5;">{{ $myCourses->count() }}</div>
        <div style="font-size: 12px; color: #6B7280;">Total Courses</div>
    </div>
    <div style="background: white; border-radius: 10px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); text-align: center;">
        <div style="font-size: 28px; font-weight: 700; color: #10B981;">{{ $myCourses->filter(fn($c) => optional($c->courseSpecification)->status === 'approved')->count() }}</div>
        <div style="font-size: 12px; color: #6B7280;">Approved Specifications</div>
    </div>
    <div style="background: white; border-radius: 10px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); text-align: center;">
        <div style="font-size: 28px; font-weight: 700; color: #F59E0B;">{{ $myCourses->filter(fn($c) => optional($c->courseSpecification)->status === 'under_review')->count() }}</div>
        <div style="font-size: 12px; color: #6B7280;">Under Review</div>
    </div>
    <div style="background: white; border-radius: 10px; padding: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); text-align: center;">
        <div style="font-size: 28px; font-weight: 700; color: #EF4444;">{{ $myCourses->filter(fn($c) => !$c->courseSpecification || $c->courseSpecification->status === 'draft')->count() }}</div>
        <div style="font-size: 12px; color: #6B7280;">Needs Completion</div>
    </div>
</div>

{{-- Courses Table --}}
<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; font-weight: 600; color: #111827; font-size: 15px;">Course List</div>
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F9FAFB;">
                <th style="padding: 12px 16px; text-align: left; font-size: 12px; color: #6B7280; font-weight: 600;">Course</th>
                <th style="padding: 12px 16px; text-align: left; font-size: 12px; color: #6B7280; font-weight: 600;">Code</th>
                <th style="padding: 12px 16px; text-align: center; font-size: 12px; color: #6B7280; font-weight: 600;">Hours</th>
                <th style="padding: 12px 16px; text-align: center; font-size: 12px; color: #6B7280; font-weight: 600;">Spec Status</th>
                <th style="padding: 12px 16px; text-align: center; font-size: 12px; color: #6B7280; font-weight: 600;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($myCourses as $course)
                @php $spec = $course->courseSpecification; @endphp
                <tr style="border-bottom: 1px solid #F3F4F6;">
                    <td style="padding: 14px 16px;">
                        <div style="font-size: 14px; font-weight: 600; color: #111827;">{{ $course->getTranslation('name', 'en') }}</div>
                        <div style="font-size: 12px; color: #9CA3AF;">{{ $course->department->getTranslation('name', 'en') ?? '' }}</div>
                    </td>
                    <td style="padding: 14px 16px; font-family: monospace; color: #374151;">{{ $course->code }}</td>
                    <td style="padding: 14px 16px; text-align: center; color: #374151;">{{ $course->credits }}</td>
                    <td style="padding: 14px 16px; text-align: center;">
                        @if($spec && $spec->status === 'approved')
                            <span style="background: #D1FAE5; color: #065F46; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 600;">✔ Approved</span>
                        @elseif($spec && $spec->status === 'under_review')
                            <span style="background: #FEF3C7; color: #92400E; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 600;">⏳ Under Review</span>
                        @elseif($spec && $spec->status === 'rejected')
                            <span style="background: #FEE2E2; color: #991B1B; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 600;">✗ Rejected</span>
                        @else
                            <span style="background: #F3F4F6; color: #6B7280; padding: 3px 10px; border-radius: 9999px; font-size: 11px; font-weight: 600;">✎ Draft</span>
                        @endif
                    </td>
                    <td style="padding: 14px 16px; text-align: center;">
                        <div style="display: flex; gap: 6px; justify-content: center;">
                            <a href="{{ route('dh.my-courses.specification', $course) }}"
                               style="background: #4F46E5; color: white; padding: 5px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">Spec</a>
                            <a href="{{ route('dh.my-courses.report', $course) }}"
                               style="background: #10B981; color: white; padding: 5px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">Report</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding: 40px; text-align: center; color: #9CA3AF;">No courses assigned to you yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
