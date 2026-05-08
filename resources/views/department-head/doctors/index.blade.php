@extends('layouts.department-head')

@section('dh_content')

<div style="margin-bottom: 24px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;">University doctors</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">
        @if(isset($university))
            <strong>{{ $university->getTranslation('name', 'en') ?? $university->name }}</strong>
            — all faculty with the doctor role (all departments).
        @else
            Department: {{ $department->getTranslation('name', 'en') }}
        @endif
    </p>
</div>

<div style="background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow: hidden;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Doctor</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Email Address</th>
                <th style="padding: 14px 16px; font-size: 13px; color: #374151; font-weight: 600;">Assigned Courses</th>
            </tr>
        </thead>
        <tbody>
            @forelse($doctors as $doctor)
            <tr style="border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                <td style="padding: 14px 16px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; background: #EEF2FF; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; color: #4338CA;">
                            {{ mb_substr($doctor->name, 0, 2, 'UTF-8') }}
                        </div>
                        <div>
                            <div style="font-weight: 600; color: #111827;">{{ $doctor->name }}</div>
                        </div>
                    </div>
                </td>
                <td style="padding: 14px 16px; color: #374151; font-size: 14px;">
                    @if($doctor->department)
                        <span style="font-weight: 600;">{{ $doctor->department->getTranslation('name', 'en') }}</span>
                        @if($doctor->department->faculty)
                            <div style="font-size: 12px; color: #6B7280; margin-top: 2px;">{{ $doctor->department->faculty->getTranslation('name', 'en') }}</div>
                        @endif
                    @else
                        <span style="color: #9CA3AF;">—</span>
                    @endif
                </td>
                <td style="padding: 14px 16px; color: #6B7280; font-size: 14px; direction: ltr; text-align: left;">{{ $doctor->email }}</td>
                <td style="padding: 14px 16px;">
                    @if(isset($doctor->courses) && $doctor->courses->isNotEmpty())
                        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                            @foreach($doctor->courses as $course)
                                <span style="background: #EEF2FF; color: #4338CA; padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; font-family: monospace;">{{ $course->code }}</span>
                            @endforeach
                        </div>
                    @else
                        <span style="color: #9CA3AF; font-size: 13px;">No courses assigned</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="padding: 48px; text-align: center; color: #9CA3AF;">
                    <div style="font-size: 32px; margin-bottom: 12px;"><i data-lucide="users"></i></div>
                    No doctors found for this university.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
