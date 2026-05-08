@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header">
    <h2>Assign Department Heads to Programs</h2>
    <p>Here you can link each academic program with its responsible department head.</p>
</div>
<div class="card" style="margin-top: 20px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <div class="form-group" style="margin-bottom: 15px;">
        <label>Select Program:</label>
        <select class="form-control" style="width: 100%; padding: 8px;">
            <option>Computer Science</option>
            <option>Software Engineering</option>
        </select>
    </div>
    <div class="form-group" style="margin-bottom: 15px;">
        <label>Select Department Head:</label>
        <select class="form-control" style="width: 100%; padding: 8px;">
            <option>Dr. Ahmed Mohamed</option>
            <option>Dr. Sarah Ali</option>
        </select>
    </div>
    <button class="btn btn-primary">Confirm Assignment</button>
</div>
@endsection
