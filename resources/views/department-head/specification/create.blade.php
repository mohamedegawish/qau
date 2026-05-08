@extends('layouts.department-head')

@section('dashboard_content')
<div class="main-header">
    <h2>Program Specification (Form 13)</h2>
    <p>Fill in the details of the academic program.</p>
</div>

<div class="card" style="margin-top: 20px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <form action="#" method="POST" class="form-container">
        @csrf
        
        <h3 style="margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">1. Basic Information</h3>
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="program_name" style="display: block; margin-bottom: 5px; font-weight: bold;">Program Name</label>
            <input type="text" id="program_name" name="program_name" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label for="program_type" style="display: block; margin-bottom: 5px; font-weight: bold;">Program Nature (Single, Double, etc.)</label>
            <select id="program_type" name="program_type" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="single">Single</option>
                <option value="double">Double</option>
                <option value="joint">Joint</option>
            </select>
        </div>

        <h3 style="margin-top: 30px; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">2. General Objectives</h3>
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="objectives" style="display: block; margin-bottom: 5px; font-weight: bold;">Program Objectives</label>
            <textarea id="objectives" name="objectives" rows="5" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
        </div>

        <h3 style="margin-top: 30px; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">3. Learning Outcomes (ILOs)</h3>
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="knowledge" style="display: block; margin-bottom: 5px; font-weight: bold;">A. Knowledge & Understanding</label>
            <textarea id="knowledge" name="knowledge" rows="3" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label for="intellectual" style="display: block; margin-bottom: 5px; font-weight: bold;">B. Intellectual Skills</label>
            <textarea id="intellectual" name="intellectual" rows="3" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn btn-primary" style="background-color: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">Save Specification</button>
            <button type="button" class="btn btn-secondary" style="background-color: #f1f1f1; color: #333; padding: 10px 20px; border: 1px solid #ccc; border-radius: 4px; cursor: pointer; font-size: 16px; margin-left: 10px;">Cancel</button>
        </div>
    </form>
</div>
@endsection
