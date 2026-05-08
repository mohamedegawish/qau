@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header" style="margin-bottom: 24px;">
    <h2 style="margin: 0; font-size: 22px; color: #111827;">Programs Overview & Statistics</h2>
    <p style="margin: 4px 0 0; color: #6B7280; font-size: 14px;">Comprehensive overview of all academic programs and their status.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 24px;">
    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-left: 4px solid #4F46E5;">
        <div style="color: #6B7280; font-size: 13px; font-weight: 600; margin-bottom: 8px;">Total Programs</div>
        <div style="font-size: 32px; font-weight: 700; color: #111827;">{{ $programs->total() }}</div>
    </div>
</div>

<div style="background: white; padding: 24px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
        <thead>
            <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB; text-align: left;">
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Program</th>
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Department</th>
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Department Head</th>
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Specifications</th>
                <th style="padding: 12px 16px; font-size: 13px; color: #374151; font-weight: 600;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($programs as $program)
            <tr style="border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background=''">
                <td style="padding: 12px 16px; font-size: 14px; color: #111827; font-weight: 500;">
                    {{ $program->getTranslation('name', 'en') ?: $program->getTranslation('name', 'ar') }}
                </td>
                <td style="padding: 12px 16px; font-size: 14px; color: #374151;">
                    {{ $program->department->getTranslation('name', 'en') ?: $program->department->getTranslation('name', 'ar') }}
                </td>
                <td style="padding: 12px 16px; font-size: 14px; color: #374151;">
                    {{ $program->head->name ?? '<span style="color:#9CA3AF;">Not assigned</span>' }}
                </td>
                <td style="padding: 12px 16px; font-size: 14px; color: #374151;">
                    {{ $program->program_specification_count }} spec(s)
                </td>
                <td style="padding: 12px 16px;">
                    <span style="background: #D1FAE5; color: #065F46; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600;">Active</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $programs->links() }}
    </div>
</div>
@endsection
