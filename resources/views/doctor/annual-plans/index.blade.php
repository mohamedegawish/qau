@extends(Auth::user()->hasRole('department_head') ? 'layouts.department-head' : 'layouts.doctor')

@section('page_title', 'My Annual Plans')

@section(Auth::user()->hasRole('department_head') ? 'dh_content' : 'doctor_content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">Annual Academic Plans</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Manage your annual academic plans for each academic year.</p>
    </div>
    <form action="{{ route('doctor.annual-plans.store') }}" method="POST" style="display: flex; gap: 8px;">
        @csrf
        @php
            $currentYear = date('Y');
            $nextYear = $currentYear + 1;
            $defaultYear = "$currentYear-$nextYear";
        @endphp
        <input type="text" name="academic_year" value="{{ $defaultYear }}" placeholder="e.g. 2025-2026" required 
               style="padding: 8px 12px; border: 1px solid #D1D5DB; border-radius: 6px; font-size: 14px;">
        <button type="submit" class="f13-btn-primary" style="padding: 8px 16px;">
            <i data-lucide="plus" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Create New Plan
        </button>
    </form>
</div>

@if(session('success'))
    <div class="f13-alert success" style="margin: 0 0 20px 0;">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="f13-alert error" style="margin: 0 0 20px 0;">{{ session('error') }}</div>
@endif

<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #F9FAFB; text-align: left; border-bottom: 1px solid #E5E7EB;">
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Academic Year</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Status</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Last Updated</th>
                    <th style="padding: 12px 20px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                <tr style="border-bottom: 1px solid #F3F4F6;">
                    <td style="padding: 14px 20px;">
                        <div style="font-weight: 700; color: #111827;">{{ $plan->academic_year }}</div>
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
                        {{ $plan->updated_at->format('M d, Y h:i A') }}
                    </td>
                    <td style="padding: 14px 20px;">
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('doctor.annual-plans.show', $plan) }}" class="f13-btn-sm" style="background:#EEF2FF; color:#4F46E5; border:none; padding:6px 12px;">
                                <i data-lucide="edit-3" style="width:14px;height:14px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Edit / View
                            </a>
                            <a href="{{ route('doctor.annual-plans.preview', $plan) }}" target="_blank" class="f13-btn-sm" style="background:#F3F4F6; color:#374151; border:none; padding:6px 12px;">
                                <i data-lucide="printer" style="width:14px;height:14px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Preview
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 40px; color: #6B7280;">
                        <i data-lucide="file-text" style="width:48px;height:48px;margin:0 auto 12px;display:block;opacity:0.3;"></i>
                        You haven't created any annual plans yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
