@extends('layouts.admin')

@section('page_title', 'Annual Faculty Plans Report')

@section('dashboard_content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">Annual Faculty Plans</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Institutional overview and tracking of academic faculty planning.</p>
    </div>
</div>

{{-- Filters --}}
<div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 24px;">
    <form action="{{ route('admin.reports.annual-plans') }}" method="GET" style="display: grid; grid-template-columns: repeat(4, 1fr) auto; gap: 16px; align-items: flex-end;">
        <div>
            <label style="font-size: 12px; font-weight: 600; color: #374151; display: block; margin-bottom: 6px;">Academic Year</label>
            <select name="year" style="width: 100%; padding: 8px; border: 1px solid #D1D5DB; border-radius: 6px;">
                <option value="">All Years</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="font-size: 12px; font-weight: 600; color: #374151; display: block; margin-bottom: 6px;">Department</label>
            <select name="department_id" style="width: 100%; padding: 8px; border: 1px solid #D1D5DB; border-radius: 6px;">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->getTranslation('name','en') }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="font-size: 12px; font-weight: 600; color: #374151; display: block; margin-bottom: 6px;">Status</label>
            <select name="status" style="width: 100%; padding: 8px; border: 1px solid #D1D5DB; border-radius: 6px;">
                <option value="">All Statuses</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>
        <div style="grid-column: 5;">
            <button type="submit" class="f13-btn-primary" style="padding: 8px 24px;">Filter Results</button>
            <a href="{{ route('admin.reports.annual-plans') }}" class="f13-btn-secondary" style="padding: 8px 16px; text-decoration: none; font-size: 14px;">Reset</a>
        </div>
    </form>
</div>

{{-- Results --}}
<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #F9FAFB; text-align: left; border-bottom: 1px solid #E5E7EB;">
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Faculty Member</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Department</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Year</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Status</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                <tr style="border-bottom: 1px solid #F3F4F6;">
                    <td style="padding: 14px 20px;">
                        <div style="font-weight: 700; color: #111827;">{{ $plan->user?->name ?? 'Unknown User' }}</div>
                        <div style="font-size: 12px; color: #6B7280;">{{ $plan->user?->email ?? 'No Email' }}</div>
                    </td>
                    <td style="padding: 14px 20px;">
                        <div style="font-size: 14px; color: #374151;">{{ $plan->user?->department?->getTranslation('name','en') ?? 'N/A' }}</div>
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
                    <td style="padding: 14px 20px;">
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.reports.annual-plans.show', $plan) }}" class="f13-btn-sm" style="background:#4F46E5; color:white; border:none; padding:6px 12px;">
                                <i data-lucide="eye" style="width:14px;height:14px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> View
                            </a>
                            <a href="{{ route('admin.reports.pdf.annual-plan', $plan) }}" target="_blank" class="f13-btn-sm" style="background:#F3F4F6; color:#374151; border:none; padding:6px 12px;">
                                <i data-lucide="printer" style="width:14px;height:14px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> PDF
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: #6B7280;">
                        No annual plans match the current filters.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
