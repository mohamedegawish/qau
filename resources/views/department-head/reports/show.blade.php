@extends('layouts.department-head')
@section('dh_content')
@include('department-head.specifications._form13_styles')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<div class="f13-header">
    <div><h2>Form No. (15) — Program Report</h2><p>{{ $program->getTranslation('name','en') }}</p></div>
    <div>
        @php $st = $report->status ?? 'draft'; @endphp
        @if($st==='approved')<span class="f13-badge approved">✔ Approved</span>
        @elseif($st==='under_review')<span class="f13-badge review">⏳ Under Review</span>
        @else <span class="f13-badge draft">✎ Draft</span>@endif
    </div>
</div>

@if(session('success'))<div class="f13-alert success">{{ session('success') }}</div>@endif

<div class="f13-info">
    <div><span class="il">University</span><span class="iv">{{ $program->department->faculty->university->getTranslation('name','en') ?? 'Delta University' }}</span></div>
    <div><span class="il">Faculty</span><span class="iv">{{ $program->department->faculty->getTranslation('name','en') ?? '—' }}</span></div>
    <div><span class="il">Department</span><span class="iv">{{ $program->department->getTranslation('name','en') }}</span></div>
    <div><span class="il">Academic Year</span><span class="iv">{{ $report->academic_year ?? date('Y').'/'.(date('Y')+1) }}</span></div>
</div>

<div class="f13-tabs" id="tabBar15">
    <button class="active" onclick="switchTab15(event,'r1')">A- Basic Information</button>
    <button onclick="switchTab15(event,'r2')">B-1 Statistics</button>
    <button onclick="switchTab15(event,'r3')">B-2 Academic Standards</button>
    <button onclick="switchTab15(event,'r4')">B-3,4 Assessment & Resources</button>
    <button onclick="switchTab15(event,'r5')">B-5 Quality & Development</button>
    <button onclick="switchTab15(event,'r6')">B-6 Development Proposals</button>
    <button onclick="switchTab15(event,'r7')">Signature</button>
</div>

<form action="{{ route('dh.reports.update', $program) }}" method="POST" id="f15form">
@csrf @method('PUT')

{{-- TAB 1: Basic Info --}}
<div id="r1" class="f13-panel">
    <h3>A- Basic Information</h3>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem">
        <div class="f13-fg"><label>Academic Year</label><input class="f13-input" name="academic_year" value="{{ old('academic_year',$report->academic_year ?? date('Y').'/'.(date('Y')+1)) }}" placeholder="e.g. 2023/2024"></div>
        <div class="f13-fg"><label>Program Duration</label><input class="f13-input" name="duration" value="{{ old('duration',$report->duration ?? $program->duration ?? '') }}" placeholder="e.g. 4 Years"></div>
        <div class="f13-fg"><label>Credit Hours / Units</label><input class="f13-input" name="credit_hours" value="{{ old('credit_hours',$report->credit_hours ?? $program->total_credits ?? '') }}"></div>
    </div>

    <div x-data="{basis: {{ json_encode($report->examiners_committee_basis ?? ['']) }}}">
        <h4 style="font-size:.9rem;color:var(--pr);margin:0 0 .5rem">Basis for forming examiners' committees</h4>
        <div class="f13-dyn-list" style="margin-bottom:1.5rem">
            <template x-for="(b,i) in basis" :key="'b'+i">
                <div class="dyn-row">
                    <input class="f13-input" :name="'examiners_committee_basis['+i+']'" x-model="basis[i]" placeholder="...">
                    <button type="button" class="f13-btn-da" @click="basis.splice(i,1)" x-show="basis.length>1">✕</button>
                </div>
            </template>
            <button type="button" class="f13-btn-sm" @click="basis.push('')">+ Add</button>
        </div>
    </div>

    <div x-data="{ext: {{ json_encode($report->external_examiner_system ?? ['']) }}}">
        <h4 style="font-size:.9rem;color:var(--wa);margin:0 0 .5rem">External examiner system (if any)</h4>
        <div class="f13-dyn-list">
            <template x-for="(e,i) in ext" :key="'e'+i">
                <div class="dyn-row">
                    <input class="f13-input" :name="'external_examiner_system['+i+']'" x-model="ext[i]" placeholder="...">
                    <button type="button" class="f13-btn-da" @click="ext.splice(i,1)" x-show="ext.length>1">✕</button>
                </div>
            </template>
            <button type="button" class="f13-btn-sm" @click="ext.push('')">+ Add</button>
        </div>
    </div>
</div>

@include('department-head.reports._form15_tabs2to6')

{{-- TAB 7: Signature --}}
<div id="r7" class="f13-panel" style="display:none">
    <h3>Signature & Approval</h3>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
        <div class="f13-fg"><label>Person responsible for program implementation</label><input class="f13-input" name="signatory_name" value="{{ old('signatory_name',$report->signatory_name ?? auth()->user()->name) }}"></div>
        <div class="f13-fg"><label>Date</label><input type="date" class="f13-input" name="signatory_date" value="{{ old('signatory_date', optional($report->signatory_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}"></div>
    </div>
</div>

{{-- FOOTER --}}
<div class="f13-footer">
    <div style="display:flex;gap:.75rem;align-items:center">
        @if($report->id)<a href="{{ route('dh.reports.preview',$program) }}" class="f13-btn f13-btn-sm" target="_blank"><i data-lucide="printer" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Print (Form 15)</a>@endif
    </div>
    <div style="display:flex;gap:.75rem">
        @if(in_array($st,['draft','rejected']))
            <button type="submit" class="f13-btn f13-btn-sc"><i data-lucide="save" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Save Draft</button>
            @if($report->id)
                <button type="button" onclick="if(confirm('Are you sure you want to submit the report?'))document.getElementById('submitForm').submit()" class="f13-btn f13-btn-su"><i data-lucide="send" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Submit for Approval</button>
            @endif
        @else
            <span style="color:var(--su);font-weight:600;font-size:.85rem">The report is under review and cannot be edited</span>
        @endif
    </div>
</div>
</form>

@if($report->id)
<form id="submitForm" action="{{ route('dh.reports.submit',$program) }}" method="POST" style="display:none">@csrf</form>
@endif

<script>
function switchTab15(e,id){
    document.querySelectorAll('.f13-panel').forEach(p=>p.style.display='none');
    document.querySelectorAll('#tabBar15 button').forEach(b=>b.classList.remove('active'));
    document.getElementById(id).style.display='block';
    e.currentTarget.classList.add('active');
    localStorage.setItem('f15_tab',id);
}
document.addEventListener('DOMContentLoaded',function(){
    var t=localStorage.getItem('f15_tab');
    if(t&&document.getElementById(t)){
        document.querySelectorAll('.f13-panel').forEach(p=>p.style.display='none');
        document.getElementById(t).style.display='block';
        document.querySelectorAll('#tabBar15 button').forEach(b=>{b.classList.remove('active');if(b.getAttribute('onclick')&&b.getAttribute('onclick').includes(t))b.classList.add('active')});
    }
});
</script>
@endsection
