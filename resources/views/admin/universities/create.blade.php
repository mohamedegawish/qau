@extends('layouts.admin')

@section('dashboard_content')
<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
    <a href="{{ route('admin.universities.index') }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;text-decoration:none;font-size:14px;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Universities
    </a>
    <span style="color: #D1D5DB;">/</span>
    <h2 style="margin: 0; font-size: 20px; color: #111827;">Add New University</h2>
</div>

<div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); max-width: 800px;">
    @if($errors->any())
        <div style="background: #FEE2E2; color: #991B1B; padding: 14px 18px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #EF4444;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li style="font-size: 14px;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.universities.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label style="display: block; margin-bottom: 8px; font-size: 13px; font-weight: 600; color: #374151;">University Name (Arabic)</label>
                <input type="text" name="name[ar]" value="{{ old('name.ar') }}" style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 6px; color: #000;" required>
                @error('name.ar') <span style="color: #EF4444; font-size: 12px;">{{ $message }}</span> @enderror
            </div>
            <div>
                <label style="display: block; margin-bottom: 8px; font-size: 13px; font-weight: 600; color: #374151;">University Name (English)</label>
                <input type="text" name="name[en]" value="{{ old('name.en') }}" style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 6px; color: #000;" required>
                @error('name.en') <span style="color: #EF4444; font-size: 12px;">{{ $message }}</span> @enderror
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 8px; font-size: 13px; font-weight: 600; color: #374151;">Description (Arabic)</label>
            <textarea name="description[ar]" style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 6px; color: #000; resize: vertical;" rows="4">{{ old('description.ar') }}</textarea>
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 8px; font-size: 13px; font-weight: 600; color: #374151;">Description (English)</label>
            <textarea name="description[en]" style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 6px; color: #000; resize: vertical;" rows="4">{{ old('description.en') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px; justify-content: flex-end; border-top: 1px solid #F3F4F6; padding-top: 20px;">
            <a href="{{ route('admin.universities.index') }}" style="padding: 10px 24px; border: 1px solid #D1D5DB; border-radius: 8px; text-decoration: none; color: #374151; font-size: 14px; font-weight: 500;">Cancel</a>
            <button type="submit" style="background: #4F46E5; color: white; padding: 10px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600;">Save University</button>
        </div>
    </form>
</div>
@endsection
