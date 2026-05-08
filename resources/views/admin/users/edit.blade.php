@extends('layouts.admin')

@section('dashboard_content')
<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
    <a href="{{ route('admin.users.index') }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;text-decoration:none;font-size:14px;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Users
    </a>
    <span style="color: #D1D5DB;">/</span>
    <h2 style="margin: 0; font-size: 20px; color: #111827;">Edit: {{ $user->name }}</h2>
</div>

<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 32px; max-width: 700px;">
    @if($errors->any())
        <div style="background: #FEE2E2; color: #991B1B; padding: 14px 18px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #EF4444;">
            <strong>Please fix the following errors:</strong>
            <ul style="margin: 8px 0 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li style="margin-top: 4px; font-size: 14px;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Name and Email --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Full Name <span style="color: #EF4444;">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('name') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; box-sizing: border-box; color: #000;">
                @error('name')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Email Address <span style="color: #EF4444;">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('email') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; box-sizing: border-box; color: #000;">
                @error('email')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Password --}}
        <div style="background: #F9FAFB; border-radius: 8px; padding: 16px; margin-bottom: 20px;">
            <p style="font-size: 13px; color: #6B7280; margin: 0 0 12px;">Leave blank if you don't want to change the password.</p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">New Password</label>
                    <input type="password" name="password" placeholder="Leave blank to keep current"
                           style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; box-sizing: border-box;">
                </div>
            </div>
        </div>

        {{-- Role and Department --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Role</label>
                <select name="role"
                        style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; background: white; box-sizing: border-box; color: #000;">
                    <option value="">-- No Change --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}"
                                {{ old('role', $user->roles->first()?->name) === $role->name ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Department</label>
                <select name="department_id"
                        style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; background: white; box-sizing: border-box; color: #000;">
                    <option value="">-- No Department --</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}"
                                {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                            {{ $department->getTranslation('name', 'en') ?: $department->getTranslation('name', 'ar') }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Active Status --}}
        <div style="margin-bottom: 24px;">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                       style="width: 16px; height: 16px; cursor: pointer;">
                <span style="font-size: 14px; font-weight: 600; color: #374151;">Active account (enabled)</span>
            </label>
        </div>

        {{-- Course Assignments (Global) --}}
        @if($user->hasRole(['doctor', 'department_head']))
        <div style="margin-bottom: 32px; padding: 20px; background: #F9FAFB; border-radius: 12px; border: 1px solid #E5E7EB;">
            <label style="display: block; font-size: 14px; font-weight: 700; color: #111827; margin-bottom: 12px;">
                <i data-lucide="book-open" style="width:16px;height:16px;display:inline-block;vertical-align:text-bottom;margin-right:4px;color:#4F46E5;"></i>
                Course Assignments (Global)
            </label>
            <p style="font-size: 12px; color: #6B7280; margin-bottom: 12px;">Assign this instructor to any courses across the university.</p>
            <select name="course_ids[]" id="course_select" multiple placeholder="Search and assign courses..." autocomplete="off">
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ $user->courses->pluck('id')->contains($course->id) ? 'selected' : '' }}>
                        {{ $course->code }} - {{ $course->getTranslation('name','en') }} ({{ $course->department->getTranslation('name','en') ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
        </div>
        @endif

        <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #F3F4F6; padding-top: 24px;">
            <a href="{{ route('admin.users.index') }}"
               style="padding: 10px 24px; border: 1px solid #D1D5DB; border-radius: 8px; color: #374151; text-decoration: none; font-size: 14px; font-weight: 500;">
                Cancel
            </a>
            <button type="submit"
                    style="padding: 10px 28px; background: #4F46E5; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;">
                Save Changes
            </button>
        </div>
    </form>
</div>
@push('head')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<style>
    .ts-control { border-radius: 8px !important; padding: 10px 14px !important; border: 1px solid #D1D5DB !important; }
    .ts-dropdown { border-radius: 8px !important; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('course_select')) {
            new TomSelect('#course_select', {
                plugins: ['remove_button'],
                maxOptions: 1000,
                persist: false,
                create: false,
            });
        }
    });
</script>
@endpush
@endsection
