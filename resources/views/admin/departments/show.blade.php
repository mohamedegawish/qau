@extends('layouts.admin')

@section('dashboard_content')
<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
    <a href="{{ route('admin.departments.index') }}" style="display:flex;align-items:center;gap:4px;color:#6B7280;text-decoration:none;font-size:14px;">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Departments
    </a>
    <span style="color: #D1D5DB;">/</span>
    <h2 style="margin: 0; font-size: 20px; color: #111827;">{{ $department->getTranslation('name', 'en') ?: $department->getTranslation('name', 'ar') }}</h2>
    @if($department->is_active)
        <span style="background: #D1FAE5; color: #065F46; padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Active</span>
    @else
        <span style="background: #FEE2E2; color: #991B1B; padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Inactive</span>
    @endif
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; align-items: start;">

    <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 10px;">
            <h3 style="margin: 0; font-size: 16px; color: #111827;">Department Details</h3>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('admin.departments.edit', $department) }}"
                   style="display:flex;align-items:center;gap:5px;padding: 8px 16px; background: #EEF2FF; color: #4F46E5; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600;">
                    <i data-lucide="pencil" style="width:13px;height:13px;"></i> Edit
                </a>
                <form action="{{ route('admin.departments.destroy', $department) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this department?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            style="display:flex;align-items:center;gap:5px;padding: 8px 16px; background: #FEE2E2; color: #EF4444; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer;">
                        <i data-lucide="trash-2" style="width:13px;height:13px;"></i> Delete
                    </button>
                </form>
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #F3F4F6;">
                <td style="padding: 12px 0; width: 160px; color: #6B7280; font-size: 13px; font-weight: 600;">Name (Arabic)</td>
                <td style="padding: 12px 0; color: #111827; font-size: 14px;">{{ $department->getTranslation('name', 'ar') }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #F3F4F6;">
                <td style="padding: 12px 0; color: #6B7280; font-size: 13px; font-weight: 600;">Name (English)</td>
                <td style="padding: 12px 0; color: #111827; font-size: 14px;">{{ $department->getTranslation('name', 'en') }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #F3F4F6;">
                <td style="padding: 12px 0; color: #6B7280; font-size: 13px; font-weight: 600;">Faculty</td>
                <td style="padding: 12px 0; color: #111827; font-size: 14px;">{{ $department->faculty->getTranslation('name', 'en') ?: $department->faculty->getTranslation('name', 'ar') }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #F3F4F6;">
                <td style="padding: 12px 0; color: #6B7280; font-size: 13px; font-weight: 600;">University</td>
                <td style="padding: 12px 0; color: #111827; font-size: 14px;">{{ $department->faculty->university ? ($department->faculty->university->getTranslation('name', 'en') ?: $department->faculty->university->getTranslation('name', 'ar')) : '-' }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #F3F4F6;">
                <td style="padding: 12px 0; color: #6B7280; font-size: 13px; font-weight: 600;">Department Head</td>
                <td style="padding: 12px 0;">
                    @if($department->head)
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 36px; height: 36px; background: #E0E7FF; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: #3730A3;">
                                {{ mb_substr($department->head->name, 0, 2, 'UTF-8') }}
                            </div>
                            <div>
                                <div style="font-size: 14px; font-weight: 600; color: #111827;">{{ $department->head->name }}</div>
                                <div style="font-size: 12px; color: #6B7280;">{{ $department->head->email }}</div>
                            </div>
                        </div>
                    @else
                        <span style="color: #9CA3AF; font-size: 14px;">Not assigned</span>
                    @endif
                </td>
            </tr>
            @if($department->description)
            <tr style="border-bottom: 1px solid #F3F4F6;">
                <td style="padding: 12px 0; color: #6B7280; font-size: 13px; font-weight: 600;">Description</td>
                <td style="padding: 12px 0; color: #374151; font-size: 14px; line-height: 1.6;">{{ $department->description }}</td>
            </tr>
            @endif
            @if($department->notes)
            <tr style="border-bottom: 1px solid #F3F4F6;">
                <td style="padding: 12px 0; color: #6B7280; font-size: 13px; font-weight: 600;">Notes</td>
                <td style="padding: 12px 0; color: #374151; font-size: 14px; line-height: 1.6;">{{ $department->notes }}</td>
            </tr>
            @endif
            <tr>
                <td style="padding: 12px 0; color: #6B7280; font-size: 13px; font-weight: 600;">Created</td>
                <td style="padding: 12px 0; color: #374151; font-size: 14px;">{{ $department->created_at->format('Y/m/d - H:i') }}</td>
            </tr>
        </table>
    </div>

    <div style="display: flex; flex-direction: column; gap: 16px;">
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; text-align: center;">
            <div style="font-size: 36px; font-weight: 700; color: #4F46E5;">{{ $department->academicPrograms->count() }}</div>
            <div style="font-size: 14px; color: #6B7280; margin-top: 4px;">Total Programs</div>
        </div>
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; text-align: center;">
            <div style="font-size: 36px; font-weight: 700; color: #10B981;">
                {{ $department->academicPrograms->filter(fn($p) => $p->programSpecification)->count() }}
            </div>
            <div style="font-size: 14px; color: #6B7280; margin-top: 4px;">Programs with Specifications</div>
        </div>
    </div>
</div>

@if($department->academicPrograms->count() > 0)
<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 24px; margin-top: 20px; overflow-x: auto;">
    <h3 style="margin: 0 0 20px; font-size: 16px; color: #111827;">Academic Programs ({{ $department->academicPrograms->count() }})</h3>
    <table style="width: 100%; border-collapse: collapse; min-width: 500px;">
        <thead>
            <tr style="background: #F9FAFB; text-align: left;">
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Program Name</th>
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Degree</th>
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Spec Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($department->academicPrograms as $program)
            <tr style="border-bottom: 1px solid #F3F4F6;">
                <td style="padding: 12px 16px; font-size: 14px; color: #111827;">{{ $program->getTranslation('name', 'en') ?: $program->getTranslation('name', 'ar') }}</td>
                <td style="padding: 12px 16px; font-size: 14px; color: #374151;">{{ $program->degree ?? '-' }}</td>
                <td style="padding: 12px 16px;">
                    @if($program->programSpecification)
                        @php $status = $program->programSpecification->status; @endphp
                        @if($status === 'approved')
                            <span style="background: #D1FAE5; color: #065F46; padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Approved</span>
                        @elseif($status === 'under_review')
                            <span style="background: #FEF3C7; color: #92400E; padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Under Review</span>
                        @elseif($status === 'rejected')
                            <span style="background: #FEE2E2; color: #991B1B; padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Rejected</span>
                        @else
                            <span style="background: #F3F4F6; color: #6B7280; padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Draft</span>
                        @endif
                    @else
                        <span style="color: #9CA3AF; font-size: 13px;">No specification</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
