@extends('layouts.admin')

@section('dashboard_content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">User Management</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Manage all system users, their roles, and account status.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" style="background: #4F46E5; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 6px; white-space: nowrap;">
        <i data-lucide="user-plus" style="width:16px;height:16px;"></i> Add User
    </a>
</div>

@if(session('success'))
<div style="background: #D1FAE5; border: 1px solid #6EE7B7; color: #065F46; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 8px;">
    <i data-lucide="check-circle" style="width:16px;height:16px;flex-shrink:0;"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="background: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 8px;">
    <i data-lucide="x-circle" style="width:16px;height:16px;flex-shrink:0;"></i> {{ session('error') }}
</div>
@endif

<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 700px;">
            <thead>
                <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">User</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Email</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Role</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Status</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Created</th>
                    <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr style="border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                    <td style="padding: 14px 16px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 38px; height: 38px; background: #EEF2FF; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #4338CA; font-size: 13px; flex-shrink: 0;">
                                {{ mb_substr($user->name, 0, 2, 'UTF-8') }}
                            </div>
                            <div>
                                <div style="font-weight: 600; font-size: 14px; color: #111827;">{{ $user->name }}</div>
                                @if($user->department)
                                <div style="font-size: 12px; color: #9CA3AF; margin-top: 1px;">{{ $user->department->getTranslation('name', 'en') ?: $user->department->getTranslation('name', 'ar') }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="padding: 14px 16px; color: #6B7280; font-size: 13px;">{{ $user->email }}</td>
                    <td style="padding: 14px 16px;">
                        <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                            @forelse($user->roles as $role)
                                <span style="background: #EEF2FF; color: #3730A3; padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">{{ $role->name }}</span>
                            @empty
                                <span style="color: #9CA3AF; font-size: 12px;">No role</span>
                            @endforelse
                        </div>
                    </td>
                    <td style="padding: 14px 16px;">
                        <form action="{{ route('admin.users.toggle-active', $user) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" title="{{ $user->is_active ? 'Click to deactivate' : 'Click to activate' }}"
                                style="background: none; border: none; cursor: pointer; padding: 0;">
                                @if($user->is_active)
                                    <span style="background: #D1FAE5; color: #065F46; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Active</span>
                                @else
                                    <span style="background: #FEE2E2; color: #991B1B; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Inactive</span>
                                @endif
                            </button>
                        </form>
                    </td>
                    <td style="padding: 14px 16px; color: #9CA3AF; font-size: 12px;">{{ $user->created_at->format('Y/m/d') }}</td>
                    <td style="padding: 14px 16px;">
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <a href="{{ route('admin.users.edit', $user) }}" style="display:flex;align-items:center;gap:4px;color:#4F46E5;text-decoration:none;font-size:13px;font-weight:600;">
                                <i data-lucide="pencil" style="width:14px;height:14px;"></i> Edit
                            </a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete user {{ addslashes($user->name) }}?')">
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
                    <td colspan="6" style="padding: 48px; text-align: center; color: #9CA3AF;">
                        <div style="margin-bottom: 12px;"><i data-lucide="users" style="width:40px;height:40px;color:#D1D5DB;"></i></div>
                        No users found in the system.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="padding: 16px 20px; border-top: 1px solid #F3F4F6;">
        {{ $users->links() }}
    </div>
</div>
@endsection
