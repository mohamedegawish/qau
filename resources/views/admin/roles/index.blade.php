@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="margin: 0; font-size: 20px; color: #111827;">Roles & Permissions</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Manage system roles and their associated permissions.</p>
    </div>
    <a href="{{ route('admin.roles.create') }}" style="display:flex;align-items:center;gap:6px;background:#4F46E5;color:white;padding:10px 20px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">
        <i data-lucide="plus" style="width:16px;height:16px;"></i> Add New Role
    </a>
</div>

<div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow-x: auto;">
    @if(session('success'))
        <div style="background: #D1FAE5; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="check-circle" style="width:16px;height:16px;flex-shrink:0;"></i> {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse; min-width: 500px;">
        <thead>
            <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Role Name</th>
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Permissions</th>
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $role)
            <tr style="border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                <td style="padding: 12px 16px; font-weight: 600; color: #111827; font-size: 14px;">{{ $role->name }}</td>
                <td style="padding: 12px 16px;">
                    <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                        @foreach($role->permissions as $permission)
                            <span style="background: #F3F4F6; color: #374151; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-family: monospace;">{{ $permission->name }}</span>
                        @endforeach
                        @if($role->permissions->isEmpty())
                            <span style="color: #9CA3AF; font-size: 12px; font-style: italic;">No permissions assigned</span>
                        @endif
                    </div>
                </td>
                <td style="padding: 12px 16px;">
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <a href="{{ route('admin.roles.edit', $role) }}"
                           style="display:flex;align-items:center;gap:4px;padding:6px 12px;background:#EEF2FF;color:#4F46E5;border-radius:6px;text-decoration:none;font-size:13px;font-weight:600;">
                            <i data-lucide="pencil" style="width:13px;height:13px;"></i> Edit Permissions
                        </a>
                        @if(!in_array($role->name, ['super_admin']))
                        <form action="{{ route('admin.roles.destroy', $role) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this role?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="display:flex;align-items:center;gap:4px;padding:6px 12px;background:#FEE2E2;color:#EF4444;border:none;border-radius:6px;cursor:pointer;font-size:13px;font-weight:600;">
                                <i data-lucide="trash-2" style="width:13px;height:13px;"></i> Delete
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
