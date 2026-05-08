@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header">
    <h2>View All Programs with Statistics</h2>
    <p>Monitor academic program performance and completion rates.</p>
</div>
<div class="card" style="margin-top: 20px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div style="flex: 1; padding: 15px; background: #e3f2fd; border-radius: 4px;">
            <strong>Active Programs:</strong> 5
        </div>
        <div style="flex: 1; padding: 15px; background: #f1f8e9; border-radius: 4px;">
            <strong>Programs with Completed Specs:</strong> 2
        </div>
    </div>
    <table class="data-table" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th style="padding: 12px; text-align: left;">Program</th>
                <th style="padding: 12px; text-align: left;">Department Head</th>
                <th style="padding: 12px; text-align: left;">Completion Rate</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">Computer Science</td>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">Dr. Ahmed Mohamed</td>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">75%</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
