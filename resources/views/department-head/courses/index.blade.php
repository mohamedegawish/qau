@extends('layouts.department-head')

@section('dh_content')

<div class="main-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">Department Courses</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Manage courses for department: {{ $department->getTranslation('name', 'en') }} and assign faculty</p>
    </div>
    <a href="{{ route('dh.courses.create') }}" style="background: #4F46E5; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">
        + Add Course
    </a>
</div>

@if(session('success'))
    <div style="background: #D1FAE5; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981;">{{ session('success') }}</div>
@endif

{{-- Stats --}}
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
    @foreach([['🗂', '#EEF2FF', $stats['total'], 'Total Courses'], ['<i data-lucide="check-circle" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i>', '#D1FAE5', $stats['active'], 'Active Courses'], ['⏳', '#FEF3C7', $stats['submitted'], 'Pending Review'], ['✔', '#F3E8FF', $stats['approved'], 'Approved Content']] as [$icon, $bg, $val, $label])
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 18px; display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; background: {{ $bg }}; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px;">{!! $icon !!}</div>
        <div>
            <div style="font-size: 24px; font-weight: 700; color: #111827;">{{ $val }}</div>
            <div style="font-size: 12px; color: #6B7280;">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Courses Table --}}
<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Code</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Course Name</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Type</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Units</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Faculty</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Content Status</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
            <tr style="border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                <td style="padding: 14px 16px;">
                    <span style="background: #EEF2FF; color: #4338CA; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-weight: 700; font-family: monospace;">{{ $course->code }}</span>
                </td>
                <td style="padding: 14px 16px;">
                    <div style="font-weight: 600; color: #111827;">{{ $course->getTranslation('name', 'en') }}</div>
                </td>
                <td style="padding: 14px 16px;">
                    @php $typeColors = ['required' => ['#EEF2FF','#4338CA'], 'elective' => ['#D1FAE5','#065F46'], 'transitional' => ['#FEF3C7','#92400E']]; $tc = $typeColors[$course->course_type] ?? ['#F3F4F6','#6B7280']; @endphp
                    <span style="background: {{ $tc[0] }}; color: {{ $tc[1] }}; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">{{ $course->course_type ?? '' }}</span>
                </td>
                <td style="padding: 14px 16px; text-align: center;">
                    <span style="background: #F3F4F6; color: #374151; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-weight: 600;">{{ $course->credits }} units</span>
                </td>
                <td style="padding: 14px 16px;">
                    @if($course->doctors->isEmpty())
                        <span style="color: #9CA3AF; font-size: 12px;">No faculty assigned</span>
                    @else
                        <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                            @foreach($course->doctors->take(2) as $doc)
                                <span style="background: #F3E8FF; color: #7C3AED; padding: 3px 8px; border-radius: 9999px; font-size: 11px;">{{ $doc->name }}</span>
                            @endforeach
                            @if($course->doctors->count() > 2)
                                <span style="color: #9CA3AF; font-size: 11px; align-self: center;">+{{ $course->doctors->count() - 2 }}</span>
                            @endif
                        </div>
                    @endif
                </td>
                <td style="padding: 14px 16px;">
                    @php $cs = $course->courseSpecification?->status ?? 'not_started'; @endphp
                    @php $csBadge = [
                        'not_started'        => ['#F3F4F6','#6B7280','—'],
                        'draft'              => ['#FEF3C7','#92400E','✎'],
                        'under_review'       => ['#DBEAFE','#1E40AF','⏳'],
                        'approved'           => ['#D1FAE5','#065F46','✔'],
                        'rejected'           => ['#FEE2E2','#991B1B','✖'],
                    ][$cs] ?? ['#F3F4F6','#6B7280','—']; @endphp
                    <span style="background: {{ $csBadge[0] }}; color: {{ $csBadge[1] }}; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">
                        {{ $csBadge[2] }} {{ ucfirst(str_replace('_', ' ', $cs)) }}
                    </span>
                </td>
                <td style="padding: 14px 16px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <a href="{{ route('dh.courses.show', $course) }}" style="color: #6B7280; font-size: 13px; text-decoration: none;">👁 View</a>
                        <a href="{{ route('dh.courses.edit', $course) }}" style="color: #4F46E5; font-size: 13px; text-decoration: none;">✏ Edit</a>
                        @if($cs === 'under_review')
                            <a href="{{ route('dh.approvals.show', $course) }}" style="color: #F59E0B; font-size: 13px; text-decoration: none;"><i data-lucide="search" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Review</a>
                        @endif
                        <form action="{{ route('dh.courses.destroy', $course) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #EF4444; cursor: pointer; font-size: 13px; padding: 0;"><i data-lucide="trash-2" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding: 48px; text-align: center; color: #9CA3AF;">
                    <div style="font-size: 32px; margin-bottom: 12px;">📭</div>
                    No courses yet.
                    <a href="{{ route('dh.courses.create') }}" style="color: #4F46E5; margin-left: 8px;">Add first course</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
