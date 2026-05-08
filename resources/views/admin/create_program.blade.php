@extends('layouts.admin')

@section('dashboard_content')
<div class="main-header">
    <h2>Create New Academic Programs (Basic Info)</h2>
    <p>Add basic data for the new academic program in the system.</p>
</div>
<div class="card" style="margin-top: 20px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <form>
        <div class="form-group" style="margin-bottom: 15px;">
            <label>Program Name:</label>
            <input type="text" class="form-control" placeholder="Enter program name" style="width: 100%; padding: 8px;">
        </div>
        <div class="form-group" style="margin-bottom: 15px;">
            <label>Program Code:</label>
            <input type="text" class="form-control" placeholder="Enter code" style="width: 100%; padding: 8px;">
        </div>
        <button type="submit" class="btn btn-primary">Save Program</button>
    </form>
</div>
@endsection
