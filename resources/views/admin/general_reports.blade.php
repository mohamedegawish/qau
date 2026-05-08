@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header">
    <h2>General Reports</h2>
    <p>Comprehensive reports on system performance and education quality.</p>
</div>
<div class="card" style="margin-top: 20px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div style="padding: 20px; border: 1px dashed #ccc; text-align: center;">
        <p>Advanced charts and statistics will appear here.</p>
        <button class="btn btn-secondary">Export PDF Report</button>
    </div>
</div>
@endsection
