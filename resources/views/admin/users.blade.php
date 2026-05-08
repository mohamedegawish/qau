@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header">
    <h2>User Management</h2>
    <p>Manage accounts (Add - Edit - Delete - Activate).</p>
</div>
<div class="card" style="margin-top: 20px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <button class="btn btn-primary" style="margin-bottom: 20px;">+ Add New User</button>
    <table class="data-table" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th style="padding: 12px; text-align: left;">Name</th>
                <th style="padding: 12px; text-align: left;">Email</th>
                <th style="padding: 12px; text-align: left;">Role</th>
                <th style="padding: 12px; text-align: left;">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">Dr. Ahmed Mohamed</td>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">ahmed@delta.edu.eg</td>
                <td style="padding: 12px; border-bottom: 1px solid #eee;">Department Head</td>
                <td style="padding: 12px; border-bottom: 1px solid #eee;"><span style="color: green;">Active</span></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
