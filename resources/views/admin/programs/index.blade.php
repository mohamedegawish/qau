@extends('layouts.admin')

@section('dashboard_content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">Academic Programs</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Manage all academic programs and track their specification status.</p>
    </div>
    <a href="{{ route('admin.programs.create') }}" style="background: #4F46E5; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 6px; white-space: nowrap;">
        <i data-lucide="plus" style="width:16px;height:16px;"></i> New Program
    </a>
</div>

@if(session('success'))
    <div style="background: #D1FAE5; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981; display: flex; align-items: center; gap: 8px;">
        <i data-lucide="check-circle" style="width:16px;height:16px;flex-shrink:0;"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background: #FEE2E2; color: #991B1B; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #EF4444; display: flex; align-items: center; gap: 8px;">
        <i data-lucide="x-circle" style="width:16px;height:16px;flex-shrink:0;"></i> {{ session('error') }}
    </div>
@endif

{{-- Stat Cards --}}
@php
    $total    = $programs->count();
    $active   = $programs->where('is_active', true)->count();
    $approved = $programs->filter(fn($p) => $p->programSpecification?->status === 'approved')->count();
    $review   = $programs->filter(fn($p) => $p->programSpecification?->status === 'under_review')->count();
@endphp

<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: #EEF2FF; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="graduation-cap" style="width:22px;height:22px;color:#4F46E5;"></i>
        </div>
        <div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $total }}</div>
            <div style="font-size: 13px; color: #6B7280;">Total Programs</div>
        </div>
    </div>
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: #D1FAE5; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="check-circle" style="width:22px;height:22px;color:#059669;"></i>
        </div>
        <div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $active }}</div>
            <div style="font-size: 13px; color: #6B7280;">Active Programs</div>
        </div>
    </div>
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: #F3E8FF; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="clipboard-list" style="width:22px;height:22px;color:#7C3AED;"></i>
        </div>
        <div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $approved }}</div>
            <div style="font-size: 13px; color: #6B7280;">Approved Specs</div>
        </div>
    </div>
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: #FEF3C7; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="clock" style="width:22px;height:22px;color:#D97706;"></i>
        </div>
        <div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $review }}</div>
            <div style="font-size: 13px; color: #6B7280;">Under Review</div>
        </div>
    </div>
</div>

{{-- Programs Table --}}
<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
            <thead>
                <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">#</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Program Name</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Department / Faculty</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Type</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Degree</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Spec Status</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Status</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programs as $program)
                <tr style="border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                    <td style="padding: 14px 16px; color: #9CA3AF; font-size: 12px;">{{ $loop->iteration }}</td>

                    <td style="padding: 14px 16px;">
                        <div style="font-weight: 600; color: #111827;">{{ $program->getTranslation('name', 'en') ?: $program->getTranslation('name', 'ar') }}</div>
                    </td>

                    <td style="padding: 14px 16px;">
                        <div style="font-size: 13.5px; color: #374151;">{{ $program->department->getTranslation('name', 'en') ?: $program->department->getTranslation('name', 'ar') }}</div>
                        <div style="font-size: 11.5px; color: #9CA3AF; margin-top: 2px;">{{ $program->department->faculty->getTranslation('name', 'en') ?? '' }}</div>
                    </td>

                    <td style="padding: 14px 16px;">
                        @php
                            $typeColors = [
                                'single' => ['bg' => '#EEF2FF', 'color' => '#4338CA'],
                                'double' => ['bg' => '#F3E8FF', 'color' => '#7C3AED'],
                                'joint'  => ['bg' => '#FEF3C7', 'color' => '#92400E'],
                            ];
                            $tc = $typeColors[$program->program_type] ?? ['bg' => '#F3F4F6', 'color' => '#6B7280'];
                        @endphp
                        <span style="background: {{ $tc['bg'] }}; color: {{ $tc['color'] }}; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">
                            {{ $program->program_type_label }}
                        </span>
                    </td>

                    <td style="padding: 14px 16px; color: #6B7280; font-size: 13px;">{{ $program->degree }}</td>

                    <td style="padding: 14px 16px;">
                        @if($program->programSpecification)
                            @php $status = $program->programSpecification->status; @endphp
                            @if($status === 'approved')
                                <span style="background: #D1FAE5; color: #065F46; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;"><i data-lucide="check" style="width:12px;height:12px;"></i> Approved</span>
                            @elseif($status === 'under_review')
                                <span style="background: #FEF3C7; color: #92400E; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;"><i data-lucide="clock" style="width:12px;height:12px;"></i> Under Review</span>
                            @elseif($status === 'rejected')
                                <span style="background: #FEE2E2; color: #991B1B; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;"><i data-lucide="x" style="width:12px;height:12px;"></i> Rejected</span>
                            @else
                                <span style="background: #F3F4F6; color: #6B7280; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Draft</span>
                            @endif
                            <div style="margin-top: 4px;">
                                <a href="{{ route('admin.approvals.show', $program->programSpecification) }}"
                                   style="font-size: 11px; color: #4F46E5; text-decoration: none; display: inline-flex; align-items: center; gap: 3px;">View Spec <i data-lucide="arrow-right" style="width:11px;height:11px;"></i></a>
                            </div>
                        @else
                            <span style="font-size: 12px; color: #9CA3AF;">No specification</span>
                        @endif
                    </td>

                    <td style="padding: 14px 16px;">
                        @if($program->is_active)
                            <span style="background: #D1FAE5; color: #065F46; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Active</span>
                        @else
                            <span style="background: #FEE2E2; color: #991B1B; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Inactive</span>
                        @endif
                    </td>

                    <td style="padding: 14px 16px;">
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <a href="{{ route('admin.programs.edit', $program) }}" style="display:flex;align-items:center;gap:4px;color:#4F46E5;font-size:13px;text-decoration:none;font-weight:600;">
                                <i data-lucide="pencil" style="width:14px;height:14px;"></i> Edit
                            </a>
                            <a href="{{ route('admin.programs.assign-head', $program) }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;font-size:13px;text-decoration:none;font-weight:600;">
                                <i data-lucide="user-check" style="width:14px;height:14px;"></i> Head
                            </a>
                            <form action="{{ route('admin.programs.destroy', $program) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this program?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:none;border:none;color:#EF4444;cursor:pointer;font-size:13px;padding:0;display:flex;align-items:center;gap:4px;font-weight:600;">
                                    <i data-lucide="trash-2" style="width:14px;height:14px;"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="padding: 48px; text-align: center; color: #9CA3AF;">
                        <div style="margin-bottom: 12px;"><i data-lucide="inbox" style="width:40px;height:40px;color:#D1D5DB;"></i></div>
                        No programs have been added yet.
                        <a href="{{ route('admin.programs.create') }}" style="color: #4F46E5; margin-left: 8px;">Add first program</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
