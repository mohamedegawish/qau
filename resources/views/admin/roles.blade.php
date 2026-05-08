@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header">
    <h2>Roles and Permissions Management</h2>
    <p>Assign permissions to each role in the system.</p>
</div>
<div class="card" style="margin-top: 20px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div style="display: flex; gap: 10px;">
        <div style="padding: 10px; border: 1px solid #ddd; border-radius: 4px;">Super Admin</div>
        <div style="padding: 10px; border: 1px solid #ddd; border-radius: 4px;">Department Head</div>
        <div style="padding: 10px; border: 1px solid #ddd; border-radius: 4px;">Doctor</div>
    </div>
    <div style="margin-top: 20px;">
        <h4>Available Permissions:</h4>
        <label><input type="checkbox" checked disabled> User Management</label><br>
        <label><input type="checkbox" checked disabled> Program Creation</label><br>
        <label><input type="checkbox" checked disabled> View Reports</label>
    </div>
</div>
@endsection
