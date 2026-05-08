@extends('layouts.admin')

@section('dashboard_content')
<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
    <a href="{{ route('admin.programs.index') }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;text-decoration:none;font-size:14px;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Programs
    </a>
    <span style="color: #D1D5DB;">/</span>
    <h2 style="margin: 0; font-size: 20px; color: #111827;">Assign Program Head</h2>
</div>

<div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); max-width: 600px;">
    <p style="margin: 0 0 24px; color: #6B7280; font-size: 14px;">
        Assign a department head to oversee the academic program:
        <strong style="color: #111827;">{{ $program->getTranslation('name', 'en') ?: $program->getTranslation('name', 'ar') }}</strong>
    </p>

    @if($errors->any())
        <div style="background: #FEE2E2; color: #991B1B; padding: 14px 18px; border-radius: 8px; margin-bottom: 24px; border-left: 4px solid #EF4444;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li style="font-size: 14px;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.programs.assign-head.update', $program) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 24px;">
            <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                Select Department Head <span style="color: #EF4444;">*</span>
            </label>
            <p style="font-size: 12px; color: #6B7280; margin: 0 0 8px;">Choose from the list of registered department heads</p>
            <select name="head_id"
                    style="width: 100%; padding: 10px 14px; border: 1px solid {{ $errors->has('head_id') ? '#EF4444' : '#D1D5DB' }}; border-radius: 8px; font-size: 14px; background: white; box-sizing: border-box; color: #000;"
                    required>
                <option value="">-- Select User --</option>
                @foreach($heads as $head)
                    <option value="{{ $head->id }}" {{ $program->head_id == $head->id ? 'selected' : '' }}>
                        {{ $head->name }} ({{ $head->email }})
                    </option>
                @endforeach
            </select>
            @error('head_id') <span style="color: #EF4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</span> @enderror
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; border-top: 1px solid #F3F4F6; padding-top: 24px;">
            <a href="{{ route('admin.programs.index') }}"
               style="padding: 10px 24px; border: 1px solid #D1D5DB; border-radius: 8px; text-decoration: none; color: #374151; font-size: 14px; font-weight: 500;">
                Cancel
            </a>
            <button type="submit"
                    style="display:flex;align-items:center;gap:6px;background: #10B981; color: white; padding: 10px 24px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 600;">
                <i data-lucide="user-check" style="width:16px;height:16px;"></i> Confirm Assignment
            </button>
        </div>
    </form>
</div>
@endsection
