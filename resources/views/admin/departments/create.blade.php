@extends('layouts.admin')

@section('dashboard_content')
<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
    <a href="{{ route('admin.departments.index') }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;text-decoration:none;font-size:14px;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Departments
    </a>
    <span style="color: #D1D5DB;">/</span>
    <h2 style="margin: 0; font-size: 20px; color: #111827;">Add New Department</h2>
</div>

<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 32px; max-width: 800px;">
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

    <form action="{{ route('admin.departments.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 24px;">
            <h3 style="font-size: 15px; font-weight: 700; color: #374151; margin: 0 0 16px; padding-bottom: 8px; border-bottom: 1px solid #F3F4F6;">
                Department Name
            </h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Name (Arabic) <span style="color: #EF4444;">*</span>
                    </label>
                    <input type="text" name="name[ar]" value="{{ old('name.ar') }}"
                           placeholder="e.g., Computer Science Department"
                           style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('name.ar') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; box-sizing: border-box; color: #000;">
                    @error('name.ar')
                        <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Name (English) <span style="color: #EF4444;">*</span>
                    </label>
                    <input type="text" name="name[en]" value="{{ old('name.en') }}"
                           placeholder="e.g., Department of Computer Science"
                           style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('name.en') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; box-sizing: border-box; color: #000;">
                    @error('name.en')
                        <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Faculty <span style="color: #EF4444;">*</span>
                </label>
                <select name="faculty_id"
                        style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('faculty_id') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; background: white; box-sizing: border-box; color: #000;">
                    <option value="">-- Select Faculty --</option>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}" {{ old('faculty_id') == $faculty->id ? 'selected' : '' }}>
                            {{ $faculty->getTranslation('name', 'en') ?: $faculty->getTranslation('name', 'ar') }}
                            @if($faculty->university)
                                ({{ $faculty->university->getTranslation('name', 'en') ?: $faculty->university->getTranslation('name', 'ar') }})
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('faculty_id')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Department Head
                    <span style="color: #9CA3AF; font-weight: 400; font-size: 12px;">(optional)</span>
                </label>
                <select name="head_id"
                        style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('head_id') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; background: white; box-sizing: border-box; color: #000;">
                    <option value="">-- No Department Head --</option>
                    @foreach($departmentHeads as $head)
                        <option value="{{ $head->id }}" {{ old('head_id') == $head->id ? 'selected' : '' }}>
                            {{ $head->name }} — {{ $head->email }}
                        </option>
                    @endforeach
                </select>
                @error('head_id')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
                @if($departmentHeads->isEmpty())
                    <p style="color: #F59E0B; font-size: 12px; margin-top: 4px;">
                        No users with the department_head role yet.
                        <a href="{{ route('admin.users.create') }}" style="color: #4F46E5;">Add a new user</a>
                    </p>
                @endif
            </div>
        </div>

        <div style="margin-bottom: 24px;">
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Description
                </label>
                <textarea name="description" rows="3"
                          placeholder="Brief description of the department and its goals..."
                          style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; resize: vertical; box-sizing: border-box; color: #000;">{{ old('description') }}</textarea>
                @error('description')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                    Notes
                </label>
                <textarea name="notes" rows="2"
                          placeholder="Any additional notes..."
                          style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; resize: vertical; box-sizing: border-box; color: #000;">{{ old('notes') }}</textarea>
                @error('notes')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div style="margin-bottom: 32px;">
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', true) ? 'checked' : '' }}
                       style="width: 16px; height: 16px; cursor: pointer;">
                <span style="font-size: 14px; font-weight: 600; color: #374151;">Active department (enabled)</span>
            </label>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #F3F4F6; padding-top: 24px;">
            <a href="{{ route('admin.departments.index') }}"
               style="padding: 10px 24px; border: 1px solid #D1D5DB; border-radius: 8px; color: #374151; text-decoration: none; font-size: 14px; font-weight: 500;">
                Cancel
            </a>
            <button type="submit"
                    style="padding: 10px 28px; background: #4F46E5; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;">
                Save Department
            </button>
        </div>
    </form>
</div>
@endsection
