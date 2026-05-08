@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header" style="margin-bottom: 20px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;">System Control Panel</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">A comprehensive overview of system status and current statistics.</p>
</div>

@if($stats['pending_approvals'] > 0)
<div style="background: #FEF3C7; border: 1px solid #F59E0B; border-radius: 10px; padding: 14px 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <i data-lucide="clock" style="width:22px;height:22px;color:#D97706;flex-shrink:0;"></i>
        <div>
            <div style="font-weight: 700; color: #92400E;">Program specifications awaiting approval</div>
            <div style="font-size: 13px; color: #B45309;">{{ $stats['pending_approvals'] }} specification(s) under review</div>
        </div>
    </div>
    <a href="{{ route('admin.approvals.index') }}" style="background: #D97706; color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; white-space: nowrap;">Review Now</a>
</div>
@endif

{{-- Stats Row 1 --}}
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px;">
    <div style="background: white; padding: 22px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 16px;">
        <div style="background: #EEF2FF; border-radius: 10px; color: #4F46E5; width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="users" style="width:22px;height:22px;"></i>
        </div>
        <div>
            <div style="color: #6B7280; font-size: 12px; margin-bottom: 2px;">Users</div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $stats['users_count'] }}</div>
        </div>
    </div>
    <div style="background: white; padding: 22px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 16px;">
        <div style="background: #D1FAE5; border-radius: 10px; color: #059669; width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="graduation-cap" style="width:22px;height:22px;"></i>
        </div>
        <div>
            <div style="color: #6B7280; font-size: 12px; margin-bottom: 2px;">Academic Programs</div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $stats['programs_count'] }}</div>
        </div>
    </div>
    <div style="background: white; padding: 22px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 16px;">
        <div style="background: #FEF3C7; border-radius: 10px; color: #D97706; width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="building" style="width:22px;height:22px;"></i>
        </div>
        <div>
            <div style="color: #6B7280; font-size: 12px; margin-bottom: 2px;">Departments</div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $stats['departments_count'] }}</div>
        </div>
    </div>
    <div style="background: white; padding: 22px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 16px;">
        <div style="background: #FCE7F3; border-radius: 10px; color: #DB2777; width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="landmark" style="width:22px;height:22px;"></i>
        </div>
        <div>
            <div style="color: #6B7280; font-size: 12px; margin-bottom: 2px;">Faculties</div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $stats['faculties_count'] }}</div>
        </div>
    </div>
</div>

{{-- Stats Row 2 --}}
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px;">
    <div style="background: white; padding: 22px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 16px;">
        <div style="background: #EDE9FE; border-radius: 10px; color: #7C3AED; width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="school" style="width:22px;height:22px;"></i>
        </div>
        <div>
            <div style="color: #6B7280; font-size: 12px; margin-bottom: 2px;">Universities</div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $stats['universities_count'] }}</div>
        </div>
    </div>
    <div style="background: white; padding: 22px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 16px; border-left: 4px solid #F59E0B;">
        <div style="background: #FEF3C7; border-radius: 10px; color: #D97706; width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="clock" style="width:22px;height:22px;"></i>
        </div>
        <div>
            <div style="color: #6B7280; font-size: 12px; margin-bottom: 2px;">Under Review</div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $stats['pending_approvals'] }}</div>
        </div>
    </div>
    <div style="background: white; padding: 22px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 16px; border-left: 4px solid #10B981;">
        <div style="background: #D1FAE5; border-radius: 10px; color: #059669; width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="check-circle" style="width:22px;height:22px;"></i>
        </div>
        <div>
            <div style="color: #6B7280; font-size: 12px; margin-bottom: 2px;">Approved Specs</div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $stats['approved_count'] }}</div>
        </div>
    </div>
    <div style="background: white; padding: 22px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 16px; border-left: 4px solid #EF4444;">
        <div style="background: #FEE2E2; border-radius: 10px; color: #DC2626; width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="x-circle" style="width:22px;height:22px;"></i>
        </div>
        <div>
            <div style="color: #6B7280; font-size: 12px; margin-bottom: 2px;">Rejected Specs</div>
            <div style="font-size: 26px; font-weight: 700; color: #111827;">{{ $stats['rejected_count'] }}</div>
        </div>
    </div>
</div>

{{-- Main Content Grid --}}
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">

    {{-- Pending Approvals --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="padding: 18px 20px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 15px; color: #111827; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="clock" style="width:16px;height:16px;color:#D97706;"></i> Specifications Under Review
            </h3>
            <a href="{{ route('admin.approvals.index') }}" style="font-size: 12px; color: #4F46E5; text-decoration: none;">View All</a>
        </div>
        <div>
            @forelse($pending_specs as $spec)
            <div style="padding: 14px 20px; border-bottom: 1px solid #F9FAFB; display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                <div style="min-width: 0;">
                    <div style="font-weight: 600; font-size: 14px; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $spec->academicProgram->getTranslation('name', 'en') ?: $spec->academicProgram->getTranslation('name', 'ar') }}</div>
                    <div style="font-size: 12px; color: #9CA3AF; margin-top: 2px;">{{ $spec->academicProgram->department->getTranslation('name', 'en') ?: $spec->academicProgram->department->getTranslation('name', 'ar') }}</div>
                </div>
                <a href="{{ route('admin.approvals.show', $spec) }}" style="background: #EEF2FF; color: #4F46E5; padding: 5px 12px; border-radius: 6px; font-size: 12px; text-decoration: none; font-weight: 600; white-space: nowrap; flex-shrink: 0;">Review</a>
            </div>
            @empty
            <div style="padding: 32px; text-align: center; color: #9CA3AF; font-size: 14px;">No specifications awaiting review.</div>
            @endforelse
        </div>
    </div>

    {{-- Recent Programs --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="padding: 18px 20px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 15px; color: #111827; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="graduation-cap" style="width:16px;height:16px;"></i> Recently Added Programs
            </h3>
            <a href="{{ route('admin.programs.index') }}" style="font-size: 12px; color: #4F46E5; text-decoration: none;">View All</a>
        </div>
        <div>
            @foreach($recent_programs as $program)
            <div style="padding: 14px 20px; border-bottom: 1px solid #F9FAFB; display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                <div style="min-width: 0;">
                    <div style="font-weight: 600; font-size: 14px; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $program->getTranslation('name', 'en') ?: $program->getTranslation('name', 'ar') }}</div>
                    <div style="font-size: 12px; color: #9CA3AF; margin-top: 2px;">{{ $program->department->getTranslation('name', 'en') ?: $program->department->getTranslation('name', 'ar') }}</div>
                </div>
                <span style="font-size: 11px; color: #9CA3AF; flex-shrink: 0;">{{ $program->created_at->diffForHumans() }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Bottom Grid --}}
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">

    {{-- Recent Users --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="padding: 18px 20px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 15px; color: #111827; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="user-plus" style="width:16px;height:16px;"></i> Recently Added Users
            </h3>
            <a href="{{ route('admin.users.index') }}" style="font-size: 12px; color: #4F46E5; text-decoration: none;">View All</a>
        </div>
        <div>
            @foreach($recent_users as $user)
            <div style="padding: 12px 20px; border-bottom: 1px solid #F9FAFB; display: flex; align-items: center; gap: 12px;">
                <div style="width: 36px; height: 36px; background: #EEF2FF; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #4338CA; font-size: 13px; flex-shrink: 0;">
                    {{ mb_substr($user->name, 0, 2, 'UTF-8') }}
                </div>
                <div style="flex: 1; min-width: 0;">
                    <div style="font-weight: 600; font-size: 13px; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $user->name }}</div>
                    <div style="font-size: 11px; color: #9CA3AF;">{{ $user->email }}</div>
                </div>
                <span style="font-size: 11px; color: #9CA3AF; flex-shrink: 0;">{{ $user->created_at->diffForHumans() }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Quick Actions --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="padding: 18px 20px; border-bottom: 1px solid #F3F4F6;">
            <h3 style="margin: 0; font-size: 15px; color: #111827; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="zap" style="width:16px;height:16px;"></i> Quick Actions
            </h3>
        </div>
        <div style="padding: 16px; display: flex; flex-direction: column; gap: 10px;">
            <a href="{{ route('admin.users.create') }}" class="quick-action-link" onmouseover="this.style.background='#EEF2FF'" onmouseout="this.style.background='#F9FAFB'" style="padding: 12px 16px; background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; text-decoration: none; color: #374151; display: flex; justify-content: space-between; align-items: center; font-size: 14px; transition: background 0.15s;">
                <span style="display: flex; align-items: center; gap: 8px;"><i data-lucide="user-plus" style="width:16px;height:16px;color:#4F46E5;"></i> Add New User</span>
                <i data-lucide="chevron-right" style="width:16px;height:16px;color:#9CA3AF;"></i>
            </a>
            <a href="{{ route('admin.programs.create') }}" onmouseover="this.style.background='#EEF2FF'" onmouseout="this.style.background='#F9FAFB'" style="padding: 12px 16px; background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; text-decoration: none; color: #374151; display: flex; justify-content: space-between; align-items: center; font-size: 14px; transition: background 0.15s;">
                <span style="display: flex; align-items: center; gap: 8px;"><i data-lucide="graduation-cap" style="width:16px;height:16px;color:#4F46E5;"></i> Create Academic Program</span>
                <i data-lucide="chevron-right" style="width:16px;height:16px;color:#9CA3AF;"></i>
            </a>
            <a href="{{ route('admin.faculties.create') }}" onmouseover="this.style.background='#EEF2FF'" onmouseout="this.style.background='#F9FAFB'" style="padding: 12px 16px; background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; text-decoration: none; color: #374151; display: flex; justify-content: space-between; align-items: center; font-size: 14px; transition: background 0.15s;">
                <span style="display: flex; align-items: center; gap: 8px;"><i data-lucide="landmark" style="width:16px;height:16px;color:#4F46E5;"></i> Add New Faculty</span>
                <i data-lucide="chevron-right" style="width:16px;height:16px;color:#9CA3AF;"></i>
            </a>
            <a href="{{ route('admin.departments.create') }}" onmouseover="this.style.background='#EEF2FF'" onmouseout="this.style.background='#F9FAFB'" style="padding: 12px 16px; background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; text-decoration: none; color: #374151; display: flex; justify-content: space-between; align-items: center; font-size: 14px; transition: background 0.15s;">
                <span style="display: flex; align-items: center; gap: 8px;"><i data-lucide="building" style="width:16px;height:16px;color:#4F46E5;"></i> Add New Department</span>
                <i data-lucide="chevron-right" style="width:16px;height:16px;color:#9CA3AF;"></i>
            </a>
            <a href="{{ route('admin.approvals.index') }}" onmouseover="this.style.background='#FDE68A'" onmouseout="this.style.background='#FEF3C7'" style="padding: 12px 16px; background: #FEF3C7; border: 1px solid #FCD34D; border-radius: 8px; text-decoration: none; color: #92400E; display: flex; justify-content: space-between; align-items: center; font-size: 14px; font-weight: 600; transition: background 0.15s;">
                <span style="display: flex; align-items: center; gap: 8px;"><i data-lucide="clock" style="width:16px;height:16px;"></i> Review Specifications ({{ $stats['pending_approvals'] }})</span>
                <i data-lucide="chevron-right" style="width:16px;height:16px;"></i>
            </a>
            <a href="{{ route('admin.reports.index') }}" onmouseover="this.style.background='#EEF2FF'" onmouseout="this.style.background='#F9FAFB'" style="padding: 12px 16px; background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; text-decoration: none; color: #374151; display: flex; justify-content: space-between; align-items: center; font-size: 14px; transition: background 0.15s;">
                <span style="display: flex; align-items: center; gap: 8px;"><i data-lucide="clipboard-list" style="width:16px;height:16px;color:#4F46E5;"></i> General Reports</span>
                <i data-lucide="chevron-right" style="width:16px;height:16px;color:#9CA3AF;"></i>
            </a>
        </div>
    </div>
</div>

@endsection
