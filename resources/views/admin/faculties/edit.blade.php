@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="margin: 0; font-size: 20px; color: #111827;">Edit Faculty</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Edit faculty details and university affiliation.</p>
    </div>
    <a href="{{ route('admin.faculties.index') }}" style="display:flex;align-items:center;gap:6px;background:#6B7280;color:white;padding:10px 20px;border-radius:6px;text-decoration:none;font-size:14px;font-weight:500;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back
    </a>
</div>

<div class="content-card" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); max-width: 800px;">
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

    <form action="{{ route('admin.faculties.update', $faculty) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 20px;">
            <label for="university_id" style="display: block; margin-bottom: 8px; font-size: 13px; font-weight: 600; color: #374151;">
                University <span style="color: #EF4444;">*</span>
            </label>
            <select name="university_id" id="university_id"
                    style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('university_id') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; background: white; box-sizing: border-box; color: #000;"
                    required>
                <option value="">-- Select University --</option>
                @foreach($universities as $university)
                    <option value="{{ $university->id }}" {{ (old('university_id') ?? $faculty->university_id) == $university->id ? 'selected' : '' }}>
                        {{ $university->getTranslation('name', 'en') ?: $university->getTranslation('name', 'ar') }}
                    </option>
                @endforeach
            </select>
            @error('university_id')
                <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label for="name_ar" style="display: block; margin-bottom: 8px; font-size: 13px; font-weight: 600; color: #374151;">
                    Faculty Name (Arabic) <span style="color: #EF4444;">*</span>
                </label>
                <input type="text" name="name[ar]" id="name_ar"
                       value="{{ old('name.ar') ?? $faculty->getTranslation('name', 'ar') }}"
                       style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('name.ar') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; box-sizing: border-box; color: #000;"
                       required>
                @error('name.ar')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="name_en" style="display: block; margin-bottom: 8px; font-size: 13px; font-weight: 600; color: #374151;">
                    Faculty Name (English) <span style="color: #EF4444;">*</span>
                </label>
                <input type="text" name="name[en]" id="name_en"
                       value="{{ old('name.en') ?? $faculty->getTranslation('name', 'en') }}"
                       style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('name.en') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; box-sizing: border-box; color: #000;"
                       required>
                @error('name.en')
                    <p style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #F3F4F6; padding-top: 24px;">
            <a href="{{ route('admin.faculties.index') }}"
               style="padding: 10px 24px; border: 1px solid #D1D5DB; border-radius: 8px; color: #374151; text-decoration: none; font-size: 14px; font-weight: 500;">
                Cancel
            </a>
            <button type="submit"
                    style="background: #4F46E5; color: white; padding: 10px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600;">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
