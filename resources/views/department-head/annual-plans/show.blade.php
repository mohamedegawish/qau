@extends('layouts.department-head')

@section('page_title', 'Review Annual Plan - ' . $plan->user->name)

@section('dh_content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-start;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">Review Annual Academic Plan</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Reviewing plan for <strong>{{ $plan->user->name }}</strong> ({{ $plan->academic_year }})</p>
    </div>
    <div style="display: flex; gap: 12px;">
        @if($plan->status === 'submitted')
            <form action="{{ route('dh.annual-plans.approve', $plan) }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="f13-btn-success" onclick="return confirm('Approve this plan?')">
                    Approve Plan
                </button>
            </form>
            <button type="button" class="f13-btn-da" onclick="document.getElementById('rejectionModal').style.display='flex'">
                Reject / Revision
            </button>
        @endif
        <a href="{{ route('admin.reports.pdf.annual-plan', $plan) }}" target="_blank" class="f13-btn-primary">
            Preview PDF
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
    {{-- Teaching Section --}}
    <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1rem; color: #111827; margin-bottom: 16px; border-bottom: 2px solid #F3F4F6; padding-bottom: 8px;">
            <i data-lucide="book-open" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:8px;color:#4F46E5;"></i>
            Teaching Activities
        </h3>
        <h4 style="font-size: 0.85rem; color: #6B7280; text-transform: uppercase; margin-bottom: 12px;">Courses to be Taught</h4>
        <ul style="list-style: none; padding: 0; margin-bottom: 20px;">
            @foreach($plan->courses_to_teach ?? [] as $c)
                <li style="padding: 8px 12px; background: #F9FAFB; border-radius: 6px; margin-bottom: 6px; font-size: 14px;">
                    <strong>{{ $c['code'] }}</strong> - {{ $c['name'] }} <span style="color: #9CA3AF;">({{ $c['semester'] }})</span>
                </li>
            @endforeach
        </ul>
        <h4 style="font-size: 0.85rem; color: #6B7280; text-transform: uppercase; margin-bottom: 12px;">Courses to be Developed</h4>
        <ul style="list-style: none; padding: 0;">
            @foreach($plan->courses_to_develop ?? [] as $d)
                <li style="padding: 8px 12px; background: #FDF2F8; border-radius: 6px; margin-bottom: 6px; font-size: 14px;">
                    <strong>{{ $d['name'] }}</strong>: {{ $d['development_areas'] }}
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Research Section --}}
    <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1rem; color: #111827; margin-bottom: 16px; border-bottom: 2px solid #F3F4F6; padding-bottom: 8px;">
            <i data-lucide="search" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:8px;color:#10B981;"></i>
            Scientific Research
        </h3>
        <h4 style="font-size: 0.85rem; color: #6B7280; text-transform: uppercase; margin-bottom: 12px;">Planned Researches</h4>
        <ul style="list-style: none; padding: 0;">
            @foreach($plan->planned_research ?? [] as $r)
                <li style="padding: 8px 12px; background: #ECFDF5; border-radius: 6px; margin-bottom: 6px; font-size: 14px;">
                    <strong>{{ $r['title'] }}</strong> <span style="display: block; font-size: 12px; color: #059669;">Expected: {{ $r['timeline'] }}</span>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Service Section --}}
    <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1rem; color: #111827; margin-bottom: 16px; border-bottom: 2px solid #F3F4F6; padding-bottom: 8px;">
            <i data-lucide="users" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:8px;color:#F59E0B;"></i>
            Service Activities
        </h3>
        <h4 style="font-size: 0.85rem; color: #6B7280; text-transform: uppercase; margin-bottom: 12px;">University Service</h4>
        <ul style="list-style: none; padding: 0; margin-bottom: 20px;">
            @foreach($plan->university_activities ?? [] as $u)
                <li style="padding: 8px 12px; background: #FFFBEB; border-radius: 6px; margin-bottom: 6px; font-size: 14px;">
                    <strong>{{ $u['activity'] }}</strong> - {{ $u['role'] }}
                </li>
            @endforeach
        </ul>
        <h4 style="font-size: 0.85rem; color: #6B7280; text-transform: uppercase; margin-bottom: 12px;">Community Service</h4>
        <ul style="list-style: none; padding: 0;">
            @foreach($plan->community_consultations ?? [] as $c)
                <li style="padding: 8px 12px; background: #F3F4F6; border-radius: 6px; margin-bottom: 6px; font-size: 14px;">
                    <strong>{{ $c['title'] }}</strong> - {{ $c['scope'] }}
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Development Section --}}
    <div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1rem; color: #111827; margin-bottom: 16px; border-bottom: 2px solid #F3F4F6; padding-bottom: 8px;">
            <i data-lucide="trending-up" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:8px;color:#EF4444;"></i>
            Capacity Development
        </h3>
        <ul style="list-style: none; padding: 0;">
            @foreach($plan->teaching_development ?? [] as $td)
                <li style="padding: 8px 12px; background: #FEF2F2; border-radius: 6px; margin-bottom: 6px; font-size: 14px;">
                    <strong>{{ $td['area'] }}</strong>: {{ $td['method'] }}
                </li>
            @endforeach
        </ul>
    </div>
</div>

{{-- Rejection Modal --}}
<div id="rejectionModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; width: 500px; padding: 32px; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);">
        <h3 style="margin: 0 0 16px; font-size: 18px; color: #111827;">Reason for Rejection / Revision</h3>
        <form action="{{ route('dh.annual-plans.reject', $plan) }}" method="POST">
            @csrf
            <textarea name="rejection_reason" required placeholder="Please explain what needs to be changed..." 
                      style="width: 100%; height: 120px; padding: 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; margin-bottom: 20px;"></textarea>
            <div style="display: flex; justify-content: flex-end; gap: 12px;">
                <button type="button" class="f13-btn-secondary" onclick="document.getElementById('rejectionModal').style.display='none'">Cancel</button>
                <button type="submit" class="f13-btn-da">Confirm Rejection</button>
            </div>
        </form>
    </div>
</div>
@endsection
