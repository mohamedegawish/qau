@extends('layouts.department-head')

@section('page_title', 'Annual Faculty Plans Review')

@section('dh_content')
<div style="margin-bottom: 24px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;">Annual Faculty Plans</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Review and approve annual academic plans for instructors in your department.</p>
</div>

@if(session('success'))
    <div class="f13-alert success" style="margin: 0 0 20px 0;">{{ session('success') }}</div>
@endif

<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #F9FAFB; text-align: left; border-bottom: 1px solid #E5E7EB;">
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Instructor</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Year</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Status</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Submission Date</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                <tr style="border-bottom: 1px solid #F3F4F6;">
                    <td style="padding: 14px 20px;">
                        <div style="font-weight: 700; color: #111827;">{{ $plan->user->name }}</div>
                        <div style="font-size: 12px; color: #6B7280;">{{ $plan->user->email }}</div>
                    </td>
                    <td style="padding: 14px 20px; font-weight: 600; color: #374151;">
                        {{ $plan->academic_year }}
                    </td>
                    <td style="padding: 14px 20px;">
                        @php
                            $badgeStyles = [
                                'draft' => 'background:#E0E7FF;color:#4338CA;',
                                'submitted' => 'background:#FEF3C7;color:#D97706;',
                                'approved' => 'background:#D1FAE5;color:#059669;',
                                'rejected' => 'background:#FEE2E2;color:#DC2626;',
                            ];
                            $style = $badgeStyles[$plan->status] ?? 'background:#F3F4F6;color:#4B5563;';
                        @endphp
                        <span style="{{ $style }} padding: 4px 10px; border-radius: 99px; font-size: 12px; font-weight: 600;">
                            {{ $plan->status_label }}
                        </span>
                    </td>
                    <td style="padding: 14px 20px; font-size: 14px; color: #6B7280;">
                        {{ $plan->updated_at->format('M d, Y') }}
                    </td>
                    <td style="padding: 14px 20px;">
                        <div style="display: flex; gap: 8px;">
                            @if($plan->status === 'submitted')
                                <a href="{{ route('dh.annual-plans.show', $plan) }}" class="f13-btn-sm" style="background:#4F46E5; color:white; border:none; padding:6px 12px;">
                                    Review Now
                                </a>
                            @else
                                <a href="{{ route('dh.annual-plans.show', $plan) }}" class="f13-btn-sm" style="background:#F3F4F6; color:#374151; border:none; padding:6px 12px;">
                                    View Details
                                </a>
                            @endif
                            <a href="{{ route('admin.reports.pdf.annual-plan', $plan) }}" target="_blank" class="f13-btn-sm" style="background:#F3F4F6; color:#374151; border:none; padding:6px 12px;">
                                <i data-lucide="printer" style="width:14px;height:14px;display:inline-block;vertical-align:text-bottom;"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: #6B7280;">
                        No annual plans submitted in your department yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
