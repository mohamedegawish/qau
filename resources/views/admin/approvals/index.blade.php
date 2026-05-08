@extends('layouts.admin')

@section('dashboard_content')
<div style="margin-bottom: 24px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;">Approvals & Review</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Review and approve program specifications submitted by department heads.</p>
</div>

@if(session('success'))
    <div style="background: #D1FAE5; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981; display: flex; align-items: center; gap: 8px;">
        <i data-lucide="check-circle" style="width:16px;height:16px;flex-shrink:0;"></i> {{ session('success') }}
    </div>
@endif

{{-- Status Filter Tabs --}}
<div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; margin-bottom: 24px;">
    @php
        $tabs = [
            'all'          => ['label' => 'All',          'color' => '#4F46E5', 'bg' => '#EEF2FF'],
            'draft'        => ['label' => 'Draft',        'color' => '#6B7280', 'bg' => '#F3F4F6'],
            'under_review' => ['label' => 'Under Review', 'color' => '#D97706', 'bg' => '#FEF3C7'],
            'approved'     => ['label' => 'Approved',     'color' => '#059669', 'bg' => '#D1FAE5'],
            'rejected'     => ['label' => 'Rejected',     'color' => '#DC2626', 'bg' => '#FEE2E2'],
        ];
    @endphp
    @foreach($tabs as $key => $tab)
        <a href="{{ route('admin.approvals.index', ['status' => $key]) }}"
           style="background: {{ $statusFilter === $key ? $tab['bg'] : 'white' }}; border: 2px solid {{ $statusFilter === $key ? $tab['color'] : '#E5E7EB' }}; border-radius: 10px; padding: 16px; text-align: center; text-decoration: none; transition: all 0.2s;">
            <div style="font-size: 26px; font-weight: 700; color: {{ $tab['color'] }};">{{ $counts[$key] }}</div>
            <div style="font-size: 12px; color: #6B7280; margin-top: 4px;">{{ $tab['label'] }}</div>
        </a>
    @endforeach
</div>

{{-- Specifications Table --}}
<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 700px;">
            <thead>
                <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Program</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Department</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Department Head</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Submitted</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Status</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($specifications as $spec)
                <tr style="border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                    <td style="padding: 14px 16px;">
                        <div style="font-weight: 600; color: #111827; font-size: 14px;">
                            {{ $spec->academicProgram->getTranslation('name', 'en') ?: $spec->academicProgram->getTranslation('name', 'ar') }}
                        </div>
                        <div style="font-size: 12px; color: #9CA3AF; margin-top: 2px;">
                            {{ $spec->academicProgram->degree ?? '' }}
                        </div>
                    </td>
                    <td style="padding: 14px 16px;">
                        <div style="font-size: 14px; color: #374151;">{{ $spec->academicProgram->department->getTranslation('name', 'en') ?: $spec->academicProgram->department->getTranslation('name', 'ar') }}</div>
                        <div style="font-size: 12px; color: #9CA3AF;">{{ $spec->academicProgram->department->faculty->getTranslation('name', 'en') ?? '' }}</div>
                    </td>
                    <td style="padding: 14px 16px;">
                        @if($spec->academicProgram->department->head)
                            <span style="font-size: 14px; color: #374151;">{{ $spec->academicProgram->department->head->name }}</span>
                        @else
                            <span style="color: #9CA3AF; font-size: 13px;">Not assigned</span>
                        @endif
                    </td>
                    <td style="padding: 14px 16px; color: #6B7280; font-size: 13px;">
                        {{ $spec->submitted_at ? $spec->submitted_at->format('Y/m/d') : '-' }}
                    </td>
                    <td style="padding: 14px 16px;">
                        @php
                            $statusStyles = [
                                'draft'        => 'background:#F3F4F6;color:#6B7280',
                                'under_review' => 'background:#FEF3C7;color:#92400E',
                                'approved'     => 'background:#D1FAE5;color:#065F46',
                                'rejected'     => 'background:#FEE2E2;color:#991B1B',
                            ];
                            $style = $statusStyles[$spec->status] ?? 'background:#F3F4F6;color:#6B7280';
                        @endphp
                        <span style="{{ $style }}; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">
                            {{ $spec->status_label }}
                        </span>
                    </td>
                    <td style="padding: 14px 16px;">
                        <a href="{{ route('admin.approvals.show', $spec) }}"
                           style="padding: 6px 14px; background: #EEF2FF; color: #4F46E5; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                            <i data-lucide="eye" style="width:13px;height:13px;"></i> View Specification
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 48px; text-align: center; color: #9CA3AF;">
                        <div style="margin-bottom: 12px;"><i data-lucide="clipboard-list" style="width:40px;height:40px;color:#D1D5DB;"></i></div>
                        <div style="font-size: 15px;">No specifications in this status.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding: 16px;">
        {{ $specifications->links() }}
    </div>
</div>
@endsection
