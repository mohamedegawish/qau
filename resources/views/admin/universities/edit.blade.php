@extends('layouts.admin')

@section('dashboard_content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 style="margin: 0; font-size: 20px; color: #111827;">Edit University</h2>
        <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Update university details in Arabic and English.</p>
    </div>
    <a href="{{ route('admin.universities.index') }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;text-decoration:none;font-size:14px;">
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
    <form action="{{ route('admin.universities.update', $university) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: #374151;">University Name (Arabic) <span style="color:#EF4444">*</span></label>
                <input type="text" name="name[ar]" value="{{ old('name.ar', $university->getTranslation('name', 'ar')) }}"
                    style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; box-sizing: border-box; color: #000;"
                    placeholder="Arabic name" required>
                @error('name.ar') <span style="color:#EF4444; font-size:12px;">{{ $message }}</span> @enderror
            </div>
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: #374151;">University Name (English) <span style="color:#EF4444">*</span></label>
                <input type="text" name="name[en]" value="{{ old('name.en', $university->getTranslation('name', 'en')) }}"
                    style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; box-sizing: border-box; color: #000;"
                    placeholder="Enter university name in English" required>
                @error('name.en') <span style="color:#EF4444; font-size:12px;">{{ $message }}</span> @enderror
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: #374151;">Description (Arabic)</label>
            <textarea name="description[ar]" rows="4"
                style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; box-sizing: border-box; resize: vertical; color: #000;"
                placeholder="Brief description in Arabic">{{ old('description.ar', $university->getTranslation('description', 'ar')) }}</textarea>
        </div>

        <div style="margin-bottom: 28px;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: #374151;">Description (English)</label>
            <textarea name="description[en]" rows="4"
                style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; box-sizing: border-box; resize: vertical; color: #000;"
                placeholder="Brief description about the university">{{ old('description.en', $university->getTranslation('description', 'en')) }}</textarea>
        </div>

        <div style="display: flex; gap: 10px; justify-content: flex-end; padding-top: 20px; border-top: 1px solid #F3F4F6;">
            <a href="{{ route('admin.universities.index') }}" style="padding: 10px 22px; border: 1px solid #D1D5DB; border-radius: 8px; text-decoration: none; color: #374151; font-size: 14px; font-weight: 500;">Cancel</a>
            <button type="submit" style="background: #4F46E5; color: white; padding: 10px 22px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600;">Save Changes</button>
        </div>
    </form>
</div>
@endsection
