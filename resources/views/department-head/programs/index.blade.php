@extends('layouts.department-head')

@section('dh_content')

<div style="margin-bottom: 24px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;">My Academic Programs</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Programs where you are the Department Head</p>
</div>

@forelse($programs as $program)
@php $spec = $program->programSpecification; $specStatus = $spec?->status ?? 'none'; @endphp
<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 16px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
            <h3 style="margin: 0 0 4px; font-size: 17px; color: #111827;">{{ $program->getTranslation('name', 'en') }}</h3>
            <div style="font-size: 13px; color: #9CA3AF; direction: ltr; text-align: left; margin-bottom: 12px;">{{ $program->getTranslation('name', 'ar') }}</div>
            <div style="display: flex; gap: 20px; font-size: 13px; color: #6B7280;">
                <span>📍 {{ $program->department->faculty->getTranslation('name', 'en') ?? '—' }}</span>
                <span><i data-lucide="building" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> {{ $program->department->getTranslation('name', 'en') }}</span>
                <span><i data-lucide="graduation-cap" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> {{ $program->degree }}</span>
                <span><i data-lucide="bar-chart-2" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> {{ $program->total_credits }} units</span>
            </div>
        </div>
        <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 10px;">
            @if($specStatus === 'approved')
                <span style="background: #D1FAE5; color: #065F46; padding: 5px 14px; border-radius: 8px; font-size: 12px; font-weight: 600;">✔ Spec Approved</span>
            @elseif($specStatus === 'under_review')
                <span style="background: #FEF3C7; color: #92400E; padding: 5px 14px; border-radius: 8px; font-size: 12px; font-weight: 600;">⏳ Spec Under Review</span>
            @elseif($specStatus === 'draft')
                <span style="background: #F3F4F6; color: #6B7280; padding: 5px 14px; border-radius: 8px; font-size: 12px; font-weight: 600;">✎ Draft</span>
            @elseif($specStatus === 'rejected')
                <span style="background: #FEE2E2; color: #991B1B; padding: 5px 14px; border-radius: 8px; font-size: 12px; font-weight: 600;">✖ Rejected — Revision Required</span>
            @else
                <span style="background: #FEE2E2; color: #991B1B; padding: 5px 14px; border-radius: 8px; font-size: 12px; font-weight: 600;">— No Specification</span>
            @endif
            <a href="{{ route('dh.specifications.show', $program) }}"
               style="background: #4F46E5; color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600;">
                Open Specification
            </a>
        </div>
    </div>
</div>
@empty
<div style="background: white; border-radius: 12px; padding: 48px; text-align: center; color: #9CA3AF;">
    <div style="font-size: 40px; margin-bottom: 12px;"><i data-lucide="graduation-cap" style="width:40px;height:40px;display:inline-block;vertical-align:text-bottom;"></i></div>
    No programs assigned to you yet. Contact administration to be assigned as a Program Head.
</div>
@endforelse

@endsection
