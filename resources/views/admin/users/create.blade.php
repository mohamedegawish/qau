@extends('layouts.admin')

@section('dashboard_content')
<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
    <a href="{{ route('admin.users.index') }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;text-decoration:none;font-size:14px;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Users
    </a>
    <span style="color: #D1D5DB;">/</span>
    <h2 style="margin: 0; font-size: 20px; color: #111827;">Add New User</h2>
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

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        {{-- Name and Email --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Full Name <span style="color: #EF4444;">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="User's full name"
                       style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('name') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; box-sizing: border-box; color: #000;">
                @error('name')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Email Address <span style="color: #EF4444;">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="example@university.edu"
                       style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('email') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; box-sizing: border-box; color: #000;">
                @error('email')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Password --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Password <span style="color: #EF4444;">*</span>
                </label>
                <input type="password" name="password"
                       placeholder="At least 8 characters"
                       style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('password') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; box-sizing: border-box;">
                @error('password')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Confirm Password <span style="color: #EF4444;">*</span>
                </label>
                <input type="password" name="password_confirmation"
                       placeholder="Re-enter password"
                       style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; box-sizing: border-box;">
            </div>
        </div>

        {{-- Role and Department --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                    Roles <span style="color: #EF4444;">*</span>
                </label>
                <div style="display: flex; flex-direction: column; gap: 8px; background: #F9FAFB; padding: 12px; border-radius: 8px; border: 1px solid #D1D5DB;">
                    @foreach($roles as $role)
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; color: #374151;">
                            <input type="checkbox" name="roles[]" value="{{ $role->name }}" 
                                   {{ is_array(old('roles')) && in_array($role->name, old('roles')) ? 'checked' : '' }}
                                   style="width: 16px; height: 16px; cursor: pointer;">
                            {{ ucwords(str_replace('_', ' ', $role->name)) }}
                        </label>
                    @endforeach
                </div>
                @error('roles')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
                <p style="font-size: 12px; color: #6B7280; margin-top: 6px;">
                    Users can have multiple roles (e.g., <strong>department_head</strong> and <strong>doctor</strong>).
                </p>
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Department
                    <span style="color: #9CA3AF; font-weight: 400; font-size: 12px;">(optional)</span>
                </label>
                <select name="department_id"
                        style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; background: white; box-sizing: border-box; color: #000;">
                    <option value="">-- No Department --</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->getTranslation('name', 'en') ?: $department->getTranslation('name', 'ar') }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Active Status --}}
        <div style="margin-bottom: 32px;">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                       style="width: 16px; height: 16px; cursor: pointer;">
                <span style="font-size: 14px; font-weight: 600; color: #374151;">Active account (enabled)</span>
            </label>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #F3F4F6; padding-top: 24px;">
            <a href="{{ route('admin.users.index') }}"
               style="padding: 10px 24px; border: 1px solid #D1D5DB; border-radius: 8px; color: #374151; text-decoration: none; font-size: 14px; font-weight: 500;">
                Cancel
            </a>
            <button type="submit"
                    style="padding: 10px 28px; background: #4F46E5; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;">
                Create User
            </button>
        </div>
    </form>
</div>
@endsection
