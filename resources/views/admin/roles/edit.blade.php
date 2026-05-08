@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="margin: 0; font-size: 20px; color: #111827;">Edit Role: {{ $role->name }}</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Edit the role name and its associated permissions.</p>
    </div>
    <a href="{{ route('admin.roles.index') }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;text-decoration:none;font-size:14px;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back to List
    </a>
</div>

@if($errors->any())
<div style="background: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #EF4444;">
    <ul style="margin: 0; padding-left: 20px;">
        @foreach($errors->all() as $error)
            <li style="font-size: 13px;">{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); max-width: 820px;">
    <form action="{{ route('admin.roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #374151;">
                Role Name <span style="color:#EF4444">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name', $role->name) }}"
                style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; box-sizing: border-box; max-width: 400px; color: #000;{{ in_array($role->name, ['super_admin']) ? ' background:#F9FAFB;color:#6B7280;' : '' }}"
                placeholder="e.g. department_head" required
                {{ in_array($role->name, ['super_admin']) ? 'readonly' : '' }}>
            @if(in_array($role->name, ['super_admin']))
                <div style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">This role name cannot be changed.</div>
            @else
                <div style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">Use lowercase letters and underscores only</div>
            @endif
            @error('name') <span style="color:#EF4444; font-size:12px; display:block; margin-top:4px;">{{ $message }}</span> @enderror
        </div>

        @if($permissions->isNotEmpty())
        <div style="margin-bottom: 28px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                <label style="font-weight: 600; font-size: 14px; color: #374151;">Permissions</label>
                <div style="display: flex; gap: 8px;">
                    <button type="button" onclick="checkAll(true)"
                            style="background: none; border: 1px solid #D1D5DB; padding: 4px 12px; border-radius: 6px; font-size: 12px; cursor: pointer; color: #374151;">
                        Select All
                    </button>
                    <button type="button" onclick="checkAll(false)"
                            style="background: none; border: 1px solid #D1D5DB; padding: 4px 12px; border-radius: 6px; font-size: 12px; cursor: pointer; color: #374151;">
                        Deselect All
                    </button>
                </div>
            </div>
            <div style="border: 1px solid #E5E7EB; border-radius: 8px; padding: 16px; display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 10px;">
                @php $rolePermissionNames = $role->permissions->pluck('name')->toArray(); @endphp
                @foreach($permissions as $permission)
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 6px 8px; border-radius: 6px;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                        {{ in_array($permission->name, old('permissions', $rolePermissionNames)) ? 'checked' : '' }}
                        style="width: 16px; height: 16px; accent-color: #4F46E5; cursor: pointer;">
                    <span style="font-size: 13px; color: #374151; font-family: monospace;">{{ $permission->name }}</span>
                </label>
                @endforeach
            </div>
        </div>
        @else
        <div style="background: #F9FAFB; border-radius: 8px; padding: 16px; margin-bottom: 24px; color: #6B7280; font-size: 13px; font-style: italic;">
            No permissions are defined in the system.
        </div>
        @endif

        <div style="display: flex; gap: 10px; justify-content: flex-end; padding-top: 20px; border-top: 1px solid #F3F4F6;">
            <a href="{{ route('admin.roles.index') }}" style="padding: 10px 22px; border: 1px solid #D1D5DB; border-radius: 8px; text-decoration: none; color: #374151; font-size: 14px;">Cancel</a>
            <button type="submit" style="background: #4F46E5; color: white; padding: 10px 22px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600;">Save Changes</button>
        </div>
    </form>
</div>

<script>
function checkAll(state) {
    document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = state);
}
</script>
@endsection
