@extends('layouts.department-head')

@section('dh_content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">Course Content Review</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Review and approve content uploaded by faculty</p>
    </div>
</div>

{{-- Filter Tabs --}}
<div style="display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap;">
    @php
        $tabs = [
            ['label' => 'All', 'value' => null, 'count' => $counts['all'], 'bg' => '#EEF2FF', 'color' => '#4338CA'],
            ['label' => 'Under Review', 'value' => 'submitted', 'count' => $counts['submitted'], 'bg' => '#DBEAFE', 'color' => '#1E40AF'],
            ['label' => 'Approved', 'value' => 'approved', 'count' => $counts['approved'], 'bg' => '#D1FAE5', 'color' => '#065F46'],
            ['label' => 'Rejected', 'value' => 'rejected', 'count' => $counts['rejected'], 'bg' => '#FEE2E2', 'color' => '#991B1B'],
            ['label' => 'Revision Requested', 'value' => 'revision_requested', 'count' => $counts['revision_requested'], 'bg' => '#FEF3C7', 'color' => '#92400E'],
        ];
    @endphp
    @foreach($tabs as $tab)
        @php $isActive = $status === $tab['value']; @endphp
        <a href="{{ route('dh.approvals.index', $tab['value'] ? ['status' => $tab['value']] : []) }}"
           style="display: flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;
                  background: {{ $isActive ? $tab['color'] : 'white' }};
                  color: {{ $isActive ? 'white' : $tab['color'] }};
                  border: 1.5px solid {{ $tab['color'] }};">
            {{ $tab['label'] }}
            <span style="background: {{ $isActive ? 'rgba(255,255,255,0.25)' : $tab['bg'] }}; padding: 2px 8px; border-radius: 9999px; font-size: 12px;">{{ $tab['count'] }}</span>
        </a>
    @endforeach
</div>

{{-- Table --}}
<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Course</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Assigned Faculty</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Submitted At</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Status</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
            <tr style="border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                <td style="padding: 14px 16px;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="background: #EEF2FF; color: #4338CA; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; font-family: monospace;">{{ $course->code }}</span>
                        <div>
                            <div style="font-weight: 600; color: #111827; font-size: 14px;">{{ $course->getTranslation('name', 'en') }}</div>
                            <div style="font-size: 12px; color: #9CA3AF;">{{ $course->credits }} units • {{ $course->course_type ?? '' }}</div>
                        </div>
                    </div>
                </td>
                <td style="padding: 14px 16px;">
                    @if($course->doctors->isEmpty())
                        <span style="color: #9CA3AF; font-size: 12px;">—</span>
                    @else
                        @foreach($course->doctors->take(2) as $doc)
                            <div style="font-size: 13px; color: #374151;">{{ $doc->name }}</div>
                        @endforeach
                        @if($course->doctors->count() > 2)
                            <div style="font-size: 12px; color: #9CA3AF;">+{{ $course->doctors->count() - 2 }} others</div>
                        @endif
                    @endif
                </td>
                <td style="padding: 14px 16px; color: #6B7280; font-size: 13px;">
                    {{ $course->courseSpecification?->submitted_at?->format('Y/m/d') ?? '—' }}
                </td>
                <td style="padding: 14px 16px;">
                    @php $cs = $course->courseSpecification?->status ?? 'draft'; @endphp
                    @php 
                        $csBadge = [
                            'draft'=>['#F3F4F6','#6B7280','—'],
                            'under_review'=>['#DBEAFE','#1E40AF','↑'],
                            'approved'=>['#D1FAE5','#065F46','✔'],
                            'rejected'=>['#FEE2E2','#991B1B','✖']
                        ][$cs] ?? ['#F3F4F6','#6B7280','—']; 
                    @endphp
                    <span style="background: {{ $csBadge[0] }}; color: {{ $csBadge[1] }}; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">
                        {{ $csBadge[2] }} {{ ucfirst(str_replace('_', ' ', $cs)) }}
                    </span>
                </td>
                <td style="padding: 14px 16px;">
                    <a href="{{ route('dh.approvals.show', $course) }}"
                       style="color: #4F46E5; font-size: 13px; text-decoration: none; font-weight: 600;">View Details <i data-lucide="arrow-right" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 48px; text-align: center; color: #9CA3AF;">
                    <div style="font-size: 32px; margin-bottom: 12px;">📭</div>
                    No courses found with this status.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
