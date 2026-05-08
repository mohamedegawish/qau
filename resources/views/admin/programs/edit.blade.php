@extends('layouts.admin')

@section('dashboard_content')

<div class="main-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="margin: 0; font-size: 22px; color: #111827;">Edit Academic Program</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">{{ $program->getTranslation('name', 'en') ?: $program->getTranslation('name', 'ar') }}</p>
    </div>
    <a href="{{ route('admin.programs.index') }}" style="display:flex;align-items:center;gap:6px;background:#F3F4F6;color:#374151;padding:10px 20px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back to List
    </a>
</div>

@if($program->programSpecification)
    @php
        $specStatus = $program->programSpecification->status;
        $statusStyles = [
            'approved'     => ['bg' => '#D1FAE5', 'border' => '#10B981', 'color' => '#065F46', 'icon' => 'check-circle'],
            'rejected'     => ['bg' => '#FEE2E2', 'border' => '#EF4444', 'color' => '#991B1B', 'icon' => 'x-circle'],
            'under_review' => ['bg' => '#FEF3C7', 'border' => '#F59E0B', 'color' => '#92400E', 'icon' => 'clock'],
            'draft'        => ['bg' => '#F3F4F6', 'border' => '#9CA3AF', 'color' => '#6B7280', 'icon' => 'pencil'],
        ];
        $ss = $statusStyles[$specStatus] ?? $statusStyles['draft'];
    @endphp
    <div style="background: {{ $ss['bg'] }}; border-left: 4px solid {{ $ss['border'] }}; color: {{ $ss['color'] }}; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
        <i data-lucide="{{ $ss['icon'] }}" style="width:16px;height:16px;flex-shrink:0;"></i>
        <div>
            Specification Status: <strong>{{ $program->programSpecification->status_label }}</strong>
            @if($specStatus === 'rejected' && $program->programSpecification->rejection_reason)
                — {{ $program->programSpecification->rejection_reason }}
            @endif
        </div>
        <a href="{{ route('admin.approvals.show', $program->programSpecification) }}"
           style="margin-left: auto; background: white; color: {{ $ss['color'] }}; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; border: 1px solid {{ $ss['border'] }};">
            View Specification
        </a>
    </div>
@endif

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

<form action="{{ route('admin.programs.update', $program) }}" method="POST" id="editProgramForm">
    @csrf
    @method('PUT')

    {{-- Section 1: Program Name --}}
    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden;">
        <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; display: flex; align-items: center; gap: 12px;">
            <div style="width: 36px; height: 36px; background: #EEF2FF; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="tag" style="width:18px;height:18px;color:#4F46E5;"></i>
            </div>
            <span style="font-weight: 600; color: #111827; font-size: 15px;">Program Name</span>
        </div>
        <div style="padding: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Name (Arabic) <span style="color: #EF4444;">*</span></label>
                    <input type="text" name="name[ar]"
                           value="{{ old('name.ar', $program->getTranslation('name', 'ar')) }}"
                           style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('name.ar') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                           required>
                    @error('name.ar') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Name (English) <span style="color: #EF4444;">*</span></label>
                    <input type="text" name="name[en]"
                           value="{{ old('name.en', $program->getTranslation('name', 'en')) }}"
                           style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('name.en') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;"
                           required>
                    @error('name.en') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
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
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Faculty <span style="color: #EF4444;">*</span></label>
                    <select id="faculty_id" onchange="filterDepartments(this.value)"
                            style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; color: #111827; outline: none; background: white; box-sizing: border-box;">
                        <option value="">— Select Faculty —</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}"
                                {{ $faculty->departments->pluck('id')->contains(old('department_id', $program->department_id)) ? 'selected' : '' }}>
                                {{ $faculty->getTranslation('name', 'en') ?: $faculty->getTranslation('name', 'ar') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Department <span style="color: #EF4444;">*</span></label>
                    <select id="department_id" name="department_id"
                            style="width: 100%; padding: 10px 12px; border: 1px solid {{ $errors->has('department_id') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; color: #111827; outline: none; background: white; box-sizing: border-box;"
                            required>
                        <option value="">— Select Department —</option>
                        @foreach($faculties as $faculty)
                            @foreach($faculty->departments as $dept)
                                <option value="{{ $dept->id }}" data-faculty="{{ $faculty->id }}"
                                        {{ old('department_id', $program->department_id) == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->getTranslation('name', 'en') ?: $dept->getTranslation('name', 'ar') }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('department_id') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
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
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Program Type <span style="color: #EF4444;">*</span></label>
                    <select name="program_type"
                            style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; color: #111827; outline: none; background: white; box-sizing: border-box;" required>
                        <option value="single" {{ old('program_type', $program->program_type) === 'single' ? 'selected' : '' }}>Single</option>
                        <option value="double" {{ old('program_type', $program->program_type) === 'double' ? 'selected' : '' }}>Double</option>
                        <option value="joint"  {{ old('program_type', $program->program_type) === 'joint'  ? 'selected' : '' }}>Joint</option>
                    </select>
                    @error('program_type') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Academic Degree <span style="color: #EF4444;">*</span></label>
                    <select name="degree"
                            style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; color: #111827; outline: none; background: white; box-sizing: border-box;" required>
                        <option value="Bachelor" {{ old('degree', $program->degree) === 'Bachelor' ? 'selected' : '' }}>Bachelor's</option>
                        <option value="Master"   {{ old('degree', $program->degree) === 'Master'   ? 'selected' : '' }}>Master's</option>
                        <option value="Doctorate" {{ old('degree', $program->degree) === 'Doctorate' ? 'selected' : '' }}>Doctorate</option>
                        <option value="Diploma"     {{ old('degree', $program->degree) === 'Diploma'     ? 'selected' : '' }}>Diploma</option>
                    </select>
                    @error('degree') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Total Credits <span style="color: #EF4444;">*</span></label>
                    <div style="display: flex; align-items: center;">
                        <input type="number" name="total_credits"
                               value="{{ old('total_credits', $program->total_credits) }}"
                               min="0" max="500"
                               style="flex: 1; padding: 10px 12px; border: 1px solid #D1D5DB; border-right: none; border-radius: 8px 0 0 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;" required>
                        <span style="padding: 10px 14px; background: #F9FAFB; border: 1px solid #D1D5DB; border-radius: 0 8px 8px 0; font-size: 14px; color: #6B7280;">Credits</span>
                    </div>
                    @error('total_credits') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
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
                       value="{{ old('approval_date', $program->approval_date?->format('Y-m-d')) }}"
                       style="width: 220px; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; color: #111827; outline: none; box-sizing: border-box;">
                @error('approval_date') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
            </div>
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Description (Arabic)</label>
                <textarea name="description[ar]" rows="3"
                          style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; color: #111827; outline: none; resize: vertical; box-sizing: border-box;">{{ old('description.ar', $program->getTranslation('description', 'ar')) }}</textarea>
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Description (English)</label>
                <textarea name="description[en]" rows="3"
                          style="width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; color: #111827; outline: none; resize: vertical; box-sizing: border-box;">{{ old('description.en', $program->getTranslation('description', 'en')) }}</textarea>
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
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $program->is_active) ? 'checked' : '' }}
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
            <i data-lucide="save" style="width:16px;height:16px;"></i> Save Changes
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
    if (!facultyId) return;
    allDeptOptions
        .filter(opt => opt.dataset.faculty === facultyId)
        .forEach(opt => deptSelect.appendChild(opt.cloneNode(true)));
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
    document.getElementById('editProgramForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.textContent = 'Saving...';
    });
});
</script>
@endpush
