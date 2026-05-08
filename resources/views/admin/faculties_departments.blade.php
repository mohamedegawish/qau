@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header">
    <h2>Manage Universities / Faculties / Departments</h2>
    <p>Here you can add and edit the organizational structure of the educational institution.</p>
</div>
<div class="card" style="margin-top: 20px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <table class="data-table" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th style="padding: 12px; text-align: left;">University</th>
                <th style="padding: 12px; text-align: left;">Faculty</th>
                <th style="padding: 12px; text-align: left;">Department</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">Delta University</td>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">Faculty of Artificial Intelligence</td>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">Computer Science</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
