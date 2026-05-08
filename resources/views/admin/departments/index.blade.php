@extends('layouts.admin')

@section('dashboard_content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">Department Management</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Manage academic departments and assign department heads.</p>
    </div>
    <a href="{{ route('admin.departments.create') }}" style="background: #4F46E5; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 6px; white-space: nowrap;">
        <i data-lucide="plus" style="width:16px;height:16px;"></i> Add Department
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

<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 700px;">
            <thead>
                <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Department</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Faculty</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Head</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Programs</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Created</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Status</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $department)
                <tr style="border-bottom: 1px solid #F3F4F6; transition: background 0.15s;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                    <td style="padding: 14px 16px;">
                        <div style="font-weight: 600; color: #111827;">{{ $department->getTranslation('name', 'en') ?: $department->getTranslation('name', 'ar') }}</div>
                    </td>
                    <td style="padding: 14px 16px; color: #374151; font-size: 14px;">
                        {{ $department->faculty->getTranslation('name', 'en') ?: $department->faculty->getTranslation('name', 'ar') }}
                        <div style="font-size: 12px; color: #9CA3AF;">{{ $department->faculty->university->getTranslation('name', 'en') ?? '' }}</div>
                    </td>
                    <td style="padding: 14px 16px;">
                        @if($department->head)
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 32px; height: 32px; background: #E0E7FF; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: #3730A3; flex-shrink: 0;">
                                    {{ mb_substr($department->head->name, 0, 2, 'UTF-8') }}
                                </div>
                                <span style="font-size: 14px; color: #374151;">{{ $department->head->name }}</span>
                            </div>
                        @else
                            <span style="color: #9CA3AF; font-size: 13px;">Not assigned</span>
                        @endif
                    </td>
                    <td style="padding: 14px 16px; text-align: center;">
                        <span style="background: #EEF2FF; color: #4F46E5; padding: 4px 10px; border-radius: 9999px; font-size: 13px; font-weight: 600;">
                            {{ $department->academic_programs_count }}
                        </span>
                    </td>
                    <td style="padding: 14px 16px; color: #6B7280; font-size: 13px;">
                        {{ $department->created_at->format('Y/m/d') }}
                    </td>
                    <td style="padding: 14px 16px;">
                        @if($department->is_active)
                            <span style="background: #D1FAE5; color: #065F46; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Active</span>
                        @else
                            <span style="background: #FEE2E2; color: #991B1B; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Inactive</span>
                        @endif
                    </td>
                    <td style="padding: 14px 16px;">
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <a href="{{ route('admin.departments.show', $department) }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;font-size:13px;text-decoration:none;font-weight:600;">
                                <i data-lucide="eye" style="width:14px;height:14px;"></i> View
                            </a>
                            <a href="{{ route('admin.departments.edit', $department) }}" style="display:flex;align-items:center;gap:4px;color:#4F46E5;font-size:13px;text-decoration:none;font-weight:600;">
                                <i data-lucide="pencil" style="width:14px;height:14px;"></i> Edit
                            </a>
                            <form action="{{ route('admin.departments.destroy', $department) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this department?')">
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
                    <td colspan="7" style="padding: 40px; text-align: center; color: #9CA3AF;">
                        No departments have been added yet.
                        <a href="{{ route('admin.departments.create') }}" style="color: #4F46E5; margin-left: 8px;">Add first department</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="padding: 16px;">
        {{ $departments->links() }}
    </div>
</div>
@endsection
