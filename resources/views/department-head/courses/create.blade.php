@extends('layouts.department-head')

@section('dh_content')

<div class="main-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">Add New Course</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Department: {{ $department->getTranslation('name', 'en') }}</p>
    </div>
    <a href="{{ route('dh.courses.index') }}" style="background: #F3F4F6; color: #374151; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;"><i data-lucide="arrow-left" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Back</a>
</div>

@if($errors->any())
    <div style="background: #FEE2E2; color: #991B1B; padding: 16px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #EF4444;">
        <div style="font-weight: 600; margin-bottom: 8px;">Please correct the following errors:</div>
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
                <li style="font-size: 14px; margin-bottom: 4px;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('dh.courses.store') }}" method="POST" id="createCourseForm">
    @csrf

    {{-- Course Data --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3_px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; gap: 12px;">
            <div style="width: 36px; height: 36px; background: #EEF2FF; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;"><i data-lucide="book" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></div>
            <span style="font-weight: 600; color: #111827; font-size: 15px;">Course Data</span>
        </div>
        <div style="padding: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 2fr 2fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Course Code <span style="color: #EF4444;">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}"
                           placeholder="e.g., CS101"
                           style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('code') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; font-family: monospace; outline: none; box-sizing: border-box;"
                           required>
                    @error('code') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Name (Arabic) <span style="color: #EF4444;">*</span></label>
                    <input type="text" name="name[ar]" value="{{ old('name.ar') }}"
                           placeholder="e.g., Introduction to Computer Science" dir="rtl"
                           style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('name.ar') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; outline: none; box-sizing: border-box;"
                           required>
                    @error('name.ar') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Name (English) <span style="color: #EF4444;">*</span></label>
                    <input type="text" name="name[en]" value="{{ old('name.en') }}"
                           placeholder="e.g., Introduction to Computer Science" dir="ltr"
                           style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('name.en') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; outline: none; box-sizing: border-box;"
                           required>
                    @error('name.en') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Course Type <span style="color: #EF4444;">*</span></label>
                    <select name="course_type"
                            style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('course_type') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; color: #111827; outline: none; background: white; box-sizing: border-box;"
                            required>
                        <option value="">— Select Type —</option>
                        <option value="required"     {{ old('course_type') === 'required'     ? 'selected' : '' }}>Required</option>
                        <option value="elective"     {{ old('course_type') === 'elective'     ? 'selected' : '' }}>Elective</option>
                        <option value="transitional" {{ old('course_type') === 'transitional' ? 'selected' : '' }}>Transitional</option>
                    </select>
                    @error('course_type') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Number of Credits <span style="color: #EF4444;">*</span></label>
                    <div style="display: flex; align-items: center;">
                        <input type="number" name="credits" value="{{ old('credits', 3) }}" min="1" max="20"
                               style="flex: 1; padding: 10px 12px; border: 1px solid #D1D5DB; border-right: none; border-radius: 8px 0 0 8px; font-size: 14px; outline: none; box-sizing: border-box;"
                               required>
                        <span style="padding: 10px 14px; background: #F9FAFB; border: 1px solid #D1D5DB; border-radius: 0 8px 8px 0; font-size: 14px; color: #6B7280;">units</span>
                    </div>
                    @error('credits') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Description --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; gap: 12px;">
            <div style="width: 36px; height: 36px; background: #D1FAE5; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;"><i data-lucide="edit" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i></div>
            <span style="font-weight: 600; color: #111827; font-size: 15px;">Short Description (Optional)</span>
        </div>
        <div style="padding: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Arabic</label>
                <textarea name="description[ar]" rows="3" dir="rtl"
                          placeholder="Brief course description..."
                          style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; resize: vertical; outline: none; box-sizing: border-box;">{{ old('description.ar') }}</textarea>
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">English</label>
                <textarea name="description[en]" rows="3" dir="ltr"
                          placeholder="Brief course description..."
                          style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; resize: vertical; outline: none; box-sizing: border-box;">{{ old('description.en') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Status --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 24px; overflow: hidden;">
        <div style="padding: 16px 20px;">
            <input type="hidden" name="is_active" value="0">
            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" checked
                       style="width: 18px; height: 18px; accent-color: #4F46E5; cursor: pointer;">
                <div>
                    <div style="font-weight: 600; color: #111827; font-size: 14px;">Active Course</div>
                    <div style="font-size: 12px; color: #6B7280;">Activate course and make it available for faculty</div>
                </div>
            </label>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end; gap: 12px;">
        <a href="{{ route('dh.courses.index') }}" style="background: #F3F4F6; color: #374151; padding: 11px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">Cancel</a>
        <button type="submit" id="submitBtn" style="background: #4F46E5; color: white; padding: 11px 32px; border-radius: 8px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
            <i data-lucide="save" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Save Course
        </button>
    </div>
</form>

@endsection

@push('scripts')
<script>
document.getElementById('createCourseForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.textContent = 'Saving...';
});
</script>
@endpush
