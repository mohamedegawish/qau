@extends('layouts.department-head')
@section('dh_content')
@include('department-head.specifications._form13_styles')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<div class="f13-header">
    <div><h2>Form No. (13) — Program Specification</h2><p>{{ $program->getTranslation('name','en') }}</p></div>
    <div>
        @php $st = $spec->status ?? 'draft'; @endphp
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
    <div><span class="il">Degree</span><span class="iv">{{ $program->degree ?? '—' }}</span></div>
    <div><span class="il">Hours</span><span class="iv">{{ $program->total_credits ?? '—' }}</span></div>
</div>

<div class="f13-tabs" id="tabBar">
    <button class="active" onclick="switchTab(event,'t1')">A- Basic Info</button>
    <button onclick="switchTab(event,'t2')">B-1 Objectives</button>
    <button onclick="switchTab(event,'t3')">B-2 Outcomes</button>
    <button onclick="switchTab(event,'t4')">B-3,4 Standards</button>
    <button onclick="switchTab(event,'t5')">B-5 Structure</button>
    <button onclick="switchTab(event,'t6')">B-6 Courses</button>
    <button onclick="switchTab(event,'t7')">B-7 Contents</button>
    <button onclick="switchTab(event,'t8')">B-8,9 Conditions</button>
    <button onclick="switchTab(event,'t9')">B-10,11 Assessment</button>
    <button onclick="switchTab(event,'t10')">B-12 Matrix</button>
    <button onclick="switchTab(event,'t11')">Signature</button>
</div>

<form action="{{ route('dh.specifications.update', $program) }}" method="POST" id="f13form">
@csrf @method('PUT')

{{-- TAB 1: Basic Info --}}
<div id="t1" class="f13-panel">
    <h3>A- Basic Program Information</h3>
    <table class="f13-table">
        <tr><td style="width:30%;font-weight:600;color:var(--tm)">Program Name (Arabic)</td><td>{{ $program->getTranslation('name','ar') }}</td></tr>
        <tr><td style="font-weight:600;color:var(--tm)">Program Name (English)</td><td style="direction:ltr;text-align:left">{{ $program->getTranslation('name','en') }}</td></tr>
        <tr><td style="font-weight:600;color:var(--tm)">Program Nature</td><td>{{ $program->program_type_label ?? $program->program_type ?? '—' }}</td></tr>
        <tr><td style="font-weight:600;color:var(--tm)">Responsible Department</td><td>{{ $program->department->getTranslation('name','en') }}</td></tr>
    </table>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1rem">
        <div class="f13-fg"><label>Program Coordinator</label><input class="f13-input" name="coordinator_name" value="{{ old('coordinator_name',$spec->coordinator_name ?? auth()->user()->name) }}"></div>
        <div class="f13-fg"><label>Faculty Council Approval Date</label><input type="date" class="f13-input" name="approval_date" value="{{ old('approval_date', optional($spec->approval_date)->format('Y-m-d') ?? '') }}"></div>
    </div>
</div>

{{-- TAB 2: General Objectives --}}
<div id="t2" class="f13-panel" style="display:none" x-data="{general_objectives: {{ json_encode($spec->general_objectives ?? ['']) }}}">
    <h3>B-1: Program General Objectives</h3>
    <div class="f13-section-hint">💡 Enter each objective in a separate field. You can add or delete objectives.</div>
    <div class="f13-dyn-list">
        <template x-for="(item,i) in general_objectives" :key="i">
            <div class="dyn-row">
                <span x-text="i+1+'.'" style="font-weight:700;color:var(--pr);min-width:24px"></span>
                <input class="f13-input" :name="'general_objectives['+i+']'" x-model="general_objectives[i]" placeholder="Enter objective...">
                <button type="button" class="f13-btn-da" @click="general_objectives.splice(i,1)" x-show="general_objectives.length>1">✕</button>
            </div>
        </template>
    </div>
    <button type="button" class="f13-btn-sm" style="margin-top:.5rem" @click="general_objectives.push('')">+ Add Objective</button>
</div>

{{-- TAB 3: ILOs (4 categories) --}}
<div id="t3" class="f13-panel" style="display:none"
     x-data="{
        ka: {{ json_encode($spec->ilos_knowledge ?? [['code'=>'A1','description'=>'']]) }},
        ib: {{ json_encode($spec->ilos_intellectual ?? [['code'=>'B1','description'=>'']]) }},
        pc: {{ json_encode($spec->ilos_professional ?? [['code'=>'C1','description'=>'']]) }},
        gd: {{ json_encode($spec->ilos_general ?? [['code'=>'D1','description'=>'']]) }}
     }">
    <h3>B-2: Intended Learning Outcomes (ILOs)</h3>

    {{-- A- Knowledge and Understanding --}}
    <div style="margin-bottom:1.5rem">
        <h4 style="font-size:.9rem;color:var(--pr);margin:0 0 .5rem">A- Knowledge and Understanding</h4>
        <template x-for="(r,i) in ka" :key="'ka'+i">
            <div class="f13-ilo-row">
                <input class="f13-input" :name="'ilos_knowledge['+i+'][code]'" x-model="r.code" placeholder="A1" style="text-align:center">
                <input class="f13-input" :name="'ilos_knowledge['+i+'][description]'" x-model="r.description" placeholder="Outcome description...">
                <button type="button" class="f13-btn-da" @click="ka.splice(i,1)" x-show="ka.length>1">✕</button>
            </div>
        </template>
        <button type="button" class="f13-btn-sm" @click="ka.push({code:'A'+(ka.length+1),description:''})">+ Add</button>
    </div>

    {{-- B- Intellectual Skills --}}
    <div style="margin-bottom:1.5rem">
        <h4 style="font-size:.9rem;color:var(--su);margin:0 0 .5rem">B- Intellectual Skills</h4>
        <template x-for="(r,i) in ib" :key="'ib'+i">
            <div class="f13-ilo-row">
                <input class="f13-input" :name="'ilos_intellectual['+i+'][code]'" x-model="r.code" placeholder="B1" style="text-align:center">
                <input class="f13-input" :name="'ilos_intellectual['+i+'][description]'" x-model="r.description" placeholder="Outcome description...">
                <button type="button" class="f13-btn-da" @click="ib.splice(i,1)" x-show="ib.length>1">✕</button>
            </div>
        </template>
        <button type="button" class="f13-btn-sm" @click="ib.push({code:'B'+(ib.length+1),description:''})">+ Add</button>
    </div>

    {{-- C- Professional Skills --}}
    <div style="margin-bottom:1.5rem">
        <h4 style="font-size:.9rem;color:var(--wa);margin:0 0 .5rem">C- Professional and Scientific Skills</h4>
        <template x-for="(r,i) in pc" :key="'pc'+i">
            <div class="f13-ilo-row">
                <input class="f13-input" :name="'ilos_professional['+i+'][code]'" x-model="r.code" placeholder="C1" style="text-align:center">
                <input class="f13-input" :name="'ilos_professional['+i+'][description]'" x-model="r.description" placeholder="Outcome description...">
                <button type="button" class="f13-btn-da" @click="pc.splice(i,1)" x-show="pc.length>1">✕</button>
            </div>
        </template>
        <button type="button" class="f13-btn-sm" @click="pc.push({code:'C'+(pc.length+1),description:''})">+ Add</button>
    </div>

    {{-- D- General Skills --}}
    <div>
        <h4 style="font-size:.9rem;color:var(--da);margin:0 0 .5rem">D- General Skills</h4>
        <template x-for="(r,i) in gd" :key="'gd'+i">
            <div class="f13-ilo-row">
                <input class="f13-input" :name="'ilos_general['+i+'][code]'" x-model="r.code" placeholder="D1" style="text-align:center">
                <input class="f13-input" :name="'ilos_general['+i+'][description]'" x-model="r.description" placeholder="Outcome description...">
                <button type="button" class="f13-btn-da" @click="gd.splice(i,1)" x-show="gd.length>1">✕</button>
            </div>
        </template>
        <button type="button" class="f13-btn-sm" @click="gd.push({code:'D'+(gd.length+1),description:''})">+ Add</button>
    </div>
</div>

{{-- TAB 4: Standards + References --}}
<div id="t4" class="f13-panel" style="display:none"
     x-data="{
        academic_standards: {{ json_encode($spec->academic_standards ?? ['']) }},
        reference_points: {{ json_encode($spec->reference_points ?? ['']) }}
     }">
    <h3>B-3: Academic Standards &amp; B-4: Reference Points</h3>
    <h4 style="font-size:.9rem;color:var(--pr);margin:0 0 .5rem">Academic Standards</h4>
    <div class="f13-dyn-list" style="margin-bottom:1.5rem">
        <template x-for="(s,i) in academic_standards" :key="'s'+i">
            <div class="dyn-row">
                <input class="f13-input" :name="'academic_standards['+i+']'" x-model="academic_standards[i]" placeholder="Enter standard...">
                <button type="button" class="f13-btn-da" @click="academic_standards.splice(i,1)" x-show="academic_standards.length>1">✕</button>
            </div>
        </template>
        <button type="button" class="f13-btn-sm" @click="academic_standards.push('')">+ Add Standard</button>
    </div>
    <h4 style="font-size:.9rem;color:var(--su);margin:0 0 .5rem">Reference Points</h4>
    <div class="f13-dyn-list">
        <template x-for="(r,i) in reference_points" :key="'r'+i">
            <div class="dyn-row">
                <input class="f13-input" :name="'reference_points['+i+']'" x-model="reference_points[i]" placeholder="Enter reference...">
                <button type="button" class="f13-btn-da" @click="reference_points.splice(i,1)" x-show="reference_points.length>1">✕</button>
            </div>
        </template>
        <button type="button" class="f13-btn-sm" @click="reference_points.push('')">+ Add Reference</button>
    </div>
</div>

{{-- TAB 5: Program Structure --}}
<div id="t5" class="f13-panel" style="display:none"
     x-data="{
        dist: {{ json_encode($spec->courses_distribution ?? ['basic_science'=>'','social'=>'','specialization'=>'','computer'=>'','field_training'=>'']) }},
        struct: {{ json_encode($spec->program_structure ?? ['theory'=>'','practical'=>'','required'=>'','transitional'=>'','elective'=>'']) }},
        levels: {{ json_encode($spec->program_levels_data ?? [['name'=>'Level 1','credits'=>'']]) }}
     }">
    <h3>B-5: Program Structure and Levels</h3>
    <div class="f13-fg"><label>Program Duration</label><input class="f13-input" name="program_duration" value="{{ old('program_duration',$spec->program_duration ?? '') }}" placeholder="Example: 4 years / 8 semesters"></div>

    <h4 style="font-size:.9rem;color:var(--pr);margin:1rem 0 .5rem">Course Distribution (%)</h4>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:.75rem;margin-bottom:1.5rem">
        <div class="f13-fg"><label>Basic Sciences</label><input class="f13-input" name="courses_distribution[basic_science]" x-model="dist.basic_science" placeholder="%"></div>
        <div class="f13-fg"><label>Social Sciences</label><input class="f13-input" name="courses_distribution[social]" x-model="dist.social" placeholder="%"></div>
        <div class="f13-fg"><label>Specialization</label><input class="f13-input" name="courses_distribution[specialization]" x-model="dist.specialization" placeholder="%"></div>
        <div class="f13-fg"><label>Computer</label><input class="f13-input" name="courses_distribution[computer]" x-model="dist.computer" placeholder="%"></div>
        <div class="f13-fg"><label>Field Training</label><input class="f13-input" name="courses_distribution[field_training]" x-model="dist.field_training" placeholder="%"></div>
    </div>

    <h4 style="font-size:.9rem;color:var(--su);margin:0 0 .5rem">Hours Distribution</h4>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:.75rem;margin-bottom:1.5rem">
        <div class="f13-fg"><label>Theory</label><input class="f13-input" name="program_structure[theory]" x-model="struct.theory"></div>
        <div class="f13-fg"><label>Practical</label><input class="f13-input" name="program_structure[practical]" x-model="struct.practical"></div>
        <div class="f13-fg"><label>Mandatory</label><input class="f13-input" name="program_structure[required]" x-model="struct.required"></div>
        <div class="f13-fg"><label>Transitional</label><input class="f13-input" name="program_structure[transitional]" x-model="struct.transitional"></div>
        <div class="f13-fg"><label>Elective</label><input class="f13-input" name="program_structure[elective]" x-model="struct.elective"></div>
    </div>

    <h4 style="font-size:.9rem;color:var(--wa);margin:0 0 .5rem">Program Levels</h4>
    <table class="f13-table">
        <thead><tr><th>Level</th><th>Required Credits</th><th style="width:50px"></th></tr></thead>
        <tbody>
            <template x-for="(lv,i) in levels" :key="'lv'+i">
                <tr>
                    <td><input :name="'program_levels_data['+i+'][name]'" x-model="lv.name"></td>
                    <td><input type="number" :name="'program_levels_data['+i+'][credits]'" x-model="lv.credits"></td>
                    <td><button type="button" class="f13-btn-da" @click="levels.splice(i,1)" x-show="levels.length>1">✕</button></td>
                </tr>
            </template>
        </tbody>
    </table>
    <button type="button" class="f13-btn-sm" style="margin-top:.5rem" @click="levels.push({name:'Level '+(levels.length+1),credits:''})">+ Add Level</button>
</div>

{{-- TAB 6: Course Tables --}}
@include('department-head.specifications._form13_tabs6to11', ['spec'=>$spec,'courses'=>$courses,'program'=>$program])

{{-- FOOTER --}}
<div class="f13-footer">
    <div style="display:flex;gap:.75rem;align-items:center">
        @if($spec->id)<a href="{{ route('dh.specifications.preview',$program) }}" class="f13-btn f13-btn-pr" target="_blank"><i data-lucide="printer" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i> Preview for Print</a>@endif
        <span style="color:var(--tm);font-size:.75rem">💡 Save before moving</span>
    </div>
    <div style="display:flex;gap:.75rem">
        @if(in_array($st,['draft','rejected']))
            <button type="submit" class="f13-btn f13-btn-sc">
                <i data-lucide="save" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i> Save Draft
            </button>
            @if($spec->id)
                <button type="button" onclick="if(confirm('Are you sure you want to submit the specification?'))document.getElementById('submitForm').submit()" class="f13-btn f13-btn-su">
                    <i data-lucide="send" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i> Submit for Approval
                </button>
            @endif
        @else
            <span style="color:var(--su);font-weight:600;font-size:.85rem">Specification is under review and cannot be edited</span>
        @endif
    </div>
</div>
</form>

@if($spec->id)
<form id="submitForm" action="{{ route('dh.specifications.submit',$program) }}" method="POST" style="display:none">@csrf</form>
@endif

<script>
function switchTab(e,id){
    document.querySelectorAll('.f13-panel').forEach(p=>p.style.display='none');
    document.querySelectorAll('.f13-tabs button').forEach(b=>b.classList.remove('active'));
    document.getElementById(id).style.display='block';
    e.currentTarget.classList.add('active');
    localStorage.setItem('f13_tab',id);
}
document.addEventListener('DOMContentLoaded',function(){
    var t=localStorage.getItem('f13_tab');
    if(t&&document.getElementById(t)){
        document.querySelectorAll('.f13-panel').forEach(p=>p.style.display='none');
        document.getElementById(t).style.display='block';
        document.querySelectorAll('.f13-tabs button').forEach(b=>{b.classList.remove('active');if(b.getAttribute('onclick')&&b.getAttribute('onclick').includes(t))b.classList.add('active')});
    }
});
</script>
@endsection
