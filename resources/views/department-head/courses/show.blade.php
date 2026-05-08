@extends('layouts.department-head')

@section('dh_content')

<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
    <div>
        <div style="display: flex; align-items: center; gap: 12px;">
            <span style="background: #EEF2FF; color: #4338CA; padding: 6px 14px; border-radius: 8px; font-size: 15px; font-weight: 700; font-family: monospace;">{{ $course->code }}</span>
            <h2 style="margin: 0; font-size: 22px; color: #111827;">{{ $course->getTranslation('name', 'en') }}</h2>
        </div>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('dh.courses.edit', $course) }}"
           style="background: #4F46E5; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">✏ Edit</a>
        <a href="{{ route('dh.courses.index') }}"
           style="background: #F3F4F6; color: #374151; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;"><i data-lucide="arrow-left" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Go Back</a>
    </div>
</div>

@if(session('success'))
    <div style="background: #D1FAE5; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #10B981;">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div style="background: #FEE2E2; color: #991B1B; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #EF4444;">{{ session('error') }}</div>
@endif

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">

    {{-- Course Info --}}
    <div>
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 20px; margin-bottom: 20px;">
            <div style="font-weight: 600; color: #111827; margin-bottom: 16px; font-size: 15px; border-bottom: 1px solid #F3F4F6; padding-bottom: 12px;"><i data-lucide="clipboard-list" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Course Information</div>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; font-size: 13px; color: #6B7280; width: 40%;">Type</td>
                    <td style="padding: 8px 0; font-size: 14px; color: #111827;">
                        @php $tc = ['required' => ['#EEF2FF','#4338CA'], 'elective' => ['#D1FAE5','#065F46'], 'transitional' => ['#FEF3C7','#92400E']][$course->course_type] ?? ['#F3F4F6','#6B7280']; @endphp
                        <span style="background: {{ $tc[0] }}; color: {{ $tc[1] }}; padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">{{ $course->course_type_label }}</span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-size: 13px; color: #6B7280;">Units</td>
                    <td style="padding: 8px 0; font-size: 14px; color: #111827; font-weight: 600;">{{ $course->credits }} units</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-size: 13px; color: #6B7280;">Status</td>
                    <td style="padding: 8px 0;">
                        @if($course->is_active)
                            <span style="background: #D1FAE5; color: #065F46; padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">● Active</span>
                        @else
                            <span style="background: #FEE2E2; color: #991B1B; padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">● Disabled</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; font-size: 13px; color: #6B7280;">Content Status</td>
                    <td style="padding: 8px 0;">
                        @php $cs = $course->courseSpecification?->status ?? 'not_started'; @endphp
                        @php $csBadge = ['not_started'=>['#F3F4F6','#6B7280'],'draft'=>['#FEF3C7','#92400E'],'under_review'=>['#DBEAFE','#1E40AF'],'approved'=>['#D1FAE5','#065F46'],'rejected'=>['#FEE2E2','#991B1B']][$cs] ?? ['#F3F4F6','#6B7280']; @endphp
                        <span style="background: {{ $csBadge[0] }}; color: {{ $csBadge[1] }}; padding: 3px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $cs)) }}</span>
                    </td>
                </tr>
                @if($course->courseSpecification?->submitted_at)
                <tr>
                    <td style="padding: 8px 0; font-size: 13px; color: #6B7280;">Submission Date</td>
                    <td style="padding: 8px 0; font-size: 13px; color: #374151;">{{ $course->courseSpecification->submitted_at->format('Y/m/d H:i') }}</td>
                </tr>
                @endif
            </table>
        </div>

        {{-- Content Status Action --}}
        @if($course->courseSpecification && $course->courseSpecification->status === 'under_review')
        <div style="background: #FEF3C7; border: 1px solid #FCD34D; border-radius: 12px; padding: 16px 20px; margin-bottom: 20px;">
            <div style="font-weight: 600; color: #92400E; margin-bottom: 8px;">⏳ Content pending your review</div>
            <a href="{{ route('dh.approvals.show', $course) }}"
               style="background: #F59E0B; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; display: inline-block;">Review Content Now</a>
        </div>
        @endif
    </div>

    {{-- Assign Doctors --}}
    <div>
        <div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden; margin-bottom: 20px;">
            <div style="padding: 16px 20px; border-bottom: 1px solid #F3F4F6; font-weight: 600; color: #111827; font-size: 15px;"><i data-lucide="users" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Assigned Faculty</div>
            <div style="padding: 12px 20px;">
                @forelse($course->instructors as $doc)
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #F9FAFB;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 36px; height: 36px; background: #EEF2FF; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: #4338CA;">
                                {{ mb_substr($doc->name, 0, 2, 'UTF-8') }}
                            </div>
                            <div>
                                <div style="font-size: 14px; font-weight: 600; color: #111827;">{{ $doc->name }}</div>
                                <div style="font-size: 12px; color: #9CA3AF;">{{ $doc->email }} • <span style="color: #6366F1;">{{ $doc->department ? ($doc->department->getTranslation('name','en') ?? 'N/A') : 'N/A' }}</span></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="padding: 16px 0; text-align: center; color: #9CA3AF; font-size: 14px;">No faculty assigned yet</div>
                @endforelse
            </div>

            {{-- Assign Form --}}
            <div style="padding: 20px; border-top: 1px solid #F3F4F6; background: #F9FAFB;">
                <div style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 12px;">Assign / Update Faculty:</div>
                <form action="{{ route('dh.courses.assign-doctors', $course) }}" method="POST">
                    @csrf
                    <div style="margin-bottom: 16px;">
                        <select name="doctor_ids[]" id="doctor_select" multiple placeholder="Search and select instructors..." autocomplete="off" style="width:100%;">
                            @foreach($availableDoctors as $doc)
                                <option value="{{ $doc->id }}" {{ $course->instructors->pluck('id')->contains($doc->id) ? 'selected' : '' }}>
                                    {{ $doc->name }} ({{ $doc->department ? ($doc->department->getTranslation('name','en') ?? 'N/A') : 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        <p style="font-size: 11px; color: #9CA3AF; margin-top: 6px;">💡 You can select any instructor from any department.</p>
                    </div>
                    <button type="submit" style="width:100%; background: #4F46E5; color: white; padding: 12px; border-radius: 8px; border: none; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;">
                        ✔ Save Assignments
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('head')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<style>
    .ts-control { border-radius: 8px !important; padding: 10px !important; border: 1px solid #D1D5DB !important; }
    .ts-dropdown { border-radius: 8px !important; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new TomSelect('#doctor_select', {
            plugins: ['remove_button'],
            maxOptions: 1000,
            persist: false,
            create: false,
        });
    });
</script>
@endpush

@endsection
