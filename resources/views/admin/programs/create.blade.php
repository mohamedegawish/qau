@extends('layouts.admin')

@section('dashboard_content')

<div class="main-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">Add New Academic Program</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Enter complete details for the new academic program</p>
    </div>
    <a href="{{ route('admin.programs.index') }}" style="display:flex;align-items:center;gap:6px;background:#F3F4F6;color:#374151;padding:10px 20px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back to List
    </a>
</div>

@if($errors->any())
    <div style="background: #FEE2E2; color: #991B1B; padding: 16px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #EF4444;">
        <div style="font-weight: 600; margin-bottom: 8px;">Please fix the following errors:</div>
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
                <li style="font-size: 14px; margin-bottom: 4px;">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.programs.store') }}" method="POST" id="createProgramForm" novalidate>
    @csrf

    {{-- Section 1: Program Name --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; gap: 12px;">
            <div style="width: 36px; height: 36px; background: #EEF2FF; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="tag" style="width:18px;height:18px;color:#4F46E5;"></i>
            </div>
            <span style="font-weight: 600; color: #111827; font-size: 15px;">Program Name</span>
            <span style="margin-left: auto; font-size: 12px; color: #9CA3AF;">Fields marked <span style="color: #EF4444;">*</span> are required</span>
        </div>
        <div style="padding: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Name (Arabic) <span style="color: #EF4444;">*</span>
                    </label>
                    <input type="text" name="name[ar]"
                           value="{{ old('name.ar') }}"
                           placeholder="e.g., Computer Science Program"
                           style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('name.ar') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                           required>
                    @error('name.ar')
                        <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Name (English) <span style="color: #EF4444;">*</span>
                    </label>
                    <input type="text" name="name[en]"
                           value="{{ old('name.en') }}"
                           placeholder="e.g., Computer Science Program"
                           style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('name.en') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                           required>
                    @error('name.en')
                        <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Section 2: Academic Affiliation --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; gap: 12px;">
            <div style="width: 36px; height: 36px; background: #FEF3C7; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="landmark" style="width:18px;height:18px;color:#D97706;"></i>
            </div>
            <span style="font-weight: 600; color: #111827; font-size: 15px;">Academic Affiliation</span>
        </div>
        <div style="padding: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Faculty <span style="color: #EF4444;">*</span>
                    </label>
                    <select id="faculty_id"
                            onchange="filterDepartments(this.value)"
                            style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; color: #111827; outline: none; background: white; box-sizing: border-box;">
                        <option value="">— Select Faculty First —</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}">
                                {{ $faculty->getTranslation('name', 'en') ?: $faculty->getTranslation('name', 'ar') }}
                            </option>
                        @endforeach
                    </select>
                    <div style="font-size: 12px; color: #9CA3AF; margin-top: 4px;">Select a faculty to filter the department list</div>
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Department <span style="color: #EF4444;">*</span>
                    </label>
                    <select id="department_id" name="department_id"
                            style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('department_id') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; color: #111827; outline: none; background: white; box-sizing: border-box;"
                            required>
                        <option value="">— Select Department —</option>
                        @foreach($faculties as $faculty)
                            @foreach($faculty->departments as $dept)
                                <option value="{{ $dept->id }}"
                                        data-faculty="{{ $faculty->id }}"
                                        {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->getTranslation('name', 'en') ?: $dept->getTranslation('name', 'ar') }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('department_id')
                        <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Section 3: Program Classification --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; gap: 12px;">
            <div style="width: 36px; height: 36px; background: #F3E8FF; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="book-open" style="width:18px;height:18px;color:#7C3AED;"></i>
            </div>
            <span style="font-weight: 600; color: #111827; font-size: 15px;">Program Classification</span>
        </div>
        <div style="padding: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Program Type <span style="color: #EF4444;">*</span>
                    </label>
                    <select name="program_type"
                            style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('program_type') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; color: #111827; outline: none; background: white; box-sizing: border-box;"
                            required>
                        <option value="">— Select Type —</option>
                        <option value="single" {{ old('program_type') === 'single' ? 'selected' : '' }}>Single</option>
                        <option value="double" {{ old('program_type') === 'double' ? 'selected' : '' }}>Double</option>
                        <option value="joint"  {{ old('program_type') === 'joint'  ? 'selected' : '' }}>Joint</option>
                    </select>
                    @error('program_type')
                        <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Academic Degree <span style="color: #EF4444;">*</span>
                    </label>
                    <select name="degree"
                            style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('degree') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; color: #111827; outline: none; background: white; box-sizing: border-box;"
                            required>
                        <option value="">— Select Degree —</option>
                        <option value="Bachelor" {{ old('degree') === 'Bachelor' ? 'selected' : '' }}>Bachelor's</option>
                        <option value="Master"   {{ old('degree') === 'Master'   ? 'selected' : '' }}>Master's</option>
                        <option value="Doctorate" {{ old('degree') === 'Doctorate' ? 'selected' : '' }}>Doctorate</option>
                        <option value="Diploma"     {{ old('degree') === 'Diploma'     ? 'selected' : '' }}>Diploma</option>
                    </select>
                    @error('degree')
                        <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Total Credit Hours <span style="color: #EF4444;">*</span>
                    </label>
                    <div style="display: flex; align-items: center;">
                        <input type="number" name="total_credits"
                               value="{{ old('total_credits', 120) }}"
                               min="0" max="500"
                               style="flex: 1; padding: 10px 12px; border: 1px solid {{ $errors->has('total_credits') ? '#EF4444' : '#D1D5DB' }}; border-right: none; border-radius: 8px 0 0 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                               required>
                        <span style="padding: 10px 14px; background: #F9FAFB; border: 1px solid #D1D5DB; border-radius: 0 8px 8px 0; font-size: 14px; color: #6B7280; white-space: nowrap;">Credits</span>
                    </div>
                    @error('total_credits')
                        <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Section 4: Additional Details --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; gap: 12px;">
            <div style="width: 36px; height: 36px; background: #D1FAE5; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="file-text" style="width:18px;height:18px;color:#059669;"></i>
            </div>
            <span style="font-weight: 600; color: #111827; font-size: 15px;">Additional Details</span>
        </div>
        <div style="padding: 20px;">
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Program Approval Date</label>
                <input type="date" name="approval_date"
                       value="{{ old('approval_date') }}"
                       style="width: 220px; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;">
                <div style="font-size: 12px; color: #9CA3AF; margin-top: 4px;">Official date of program accreditation</div>
                @error('approval_date')
                    <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Description (Arabic)</label>
                <textarea name="description[ar]" rows="3"
                          placeholder="Write a brief description of the program in Arabic..."
                          style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; color: #111827; outline: none; resize: vertical; box-sizing: border-box;">{{ old('description.ar') }}</textarea>
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Description (English)</label>
                <textarea name="description[en]" rows="3"
                          placeholder="Write a brief description of the program in English..."
                          style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; color: #111827; outline: none; resize: vertical; box-sizing: border-box;">{{ old('description.en') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Section 5: Program Status --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 24px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; gap: 12px;">
            <div style="width: 36px; height: 36px; background: #EEF2FF; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="toggle-right" style="width:18px;height:18px;color:#4F46E5;"></i>
            </div>
            <span style="font-weight: 600; color: #111827; font-size: 15px;">Program Status</span>
        </div>
        <div style="padding: 20px;">
            <input type="hidden" name="is_active" value="0">
            <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                <input type="checkbox" id="is_active_toggle" name="is_active" value="1"
                       {{ old('is_active', true) ? 'checked' : '' }}
                       style="width: 18px; height: 18px; accent-color: #4F46E5; cursor: pointer;">
                <div>
                    <div style="font-weight: 600; color: #111827; font-size: 14px;">Active program (enabled)</div>
                    <div style="font-size: 12px; color: #6B7280; margin-top: 2px;">The program can be temporarily deactivated without deleting it</div>
                </div>
            </label>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end; gap: 12px; padding-top: 8px;">
        <a href="{{ route('admin.programs.index') }}"
           style="background: #F3F4F6; color: #374151; padding: 11px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">
            Cancel
        </a>
        <button type="submit" id="submitBtn"
                style="display:flex;align-items:center;gap:6px;background: #4F46E5; color: white; padding: 11px 32px; border-radius: 8px; border: none; font-size: 14px; font-weight: 600; cursor: pointer;">
            <i data-lucide="save" style="width:16px;height:16px;"></i> Save Program
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script>
const deptSelect     = document.getElementById('department_id');
const allDeptOptions = Array.from(deptSelect.options).slice(1);

function filterDepartments(facultyId) {
    while (deptSelect.options.length > 1) deptSelect.remove(1);
    if (!facultyId) {
        deptSelect.options[0].text = '— Select Department —';
        return;
    }
    const filtered = allDeptOptions.filter(opt => opt.dataset.faculty === facultyId);
    if (filtered.length === 0) {
        deptSelect.options[0].text = '— No departments in this faculty —';
        return;
    }
    deptSelect.options[0].text = '— Select Department —';
    filtered.forEach(opt => deptSelect.appendChild(opt.cloneNode(true)));
}

document.addEventListener('DOMContentLoaded', function () {
    const selectedDept = deptSelect.value;
    if (selectedDept) {
        const matchOpt = allDeptOptions.find(o => o.value === selectedDept);
        if (matchOpt) {
            document.getElementById('faculty_id').value = matchOpt.dataset.faculty;
            filterDepartments(matchOpt.dataset.faculty);
            deptSelect.value = selectedDept;
        }
    }

    document.getElementById('createProgramForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Saving...';
    });
});
</script>
@endpush
