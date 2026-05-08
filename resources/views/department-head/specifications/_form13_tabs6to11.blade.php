@php
// Pre-build course data from existing courses if spec data is empty
$reqCourses = $courses->where('course_type','required')->map(fn($c)=>['code'=>$c->code,'name'=>$c->getTranslation('name','en'),'credits'=>$c->credits,'theory'=>'','exercise'=>'','practical'=>'','level'=>'','semester'=>''])->values()->toArray();
$trnCourses = $courses->where('course_type','transitional')->map(fn($c)=>['code'=>$c->code,'name'=>$c->getTranslation('name','en'),'credits'=>$c->credits,'theory'=>'','exercise'=>'','practical'=>'','level'=>'','semester'=>''])->values()->toArray();
$elcCourses = $courses->where('course_type','elective')->map(fn($c)=>['code'=>$c->code,'name'=>$c->getTranslation('name','en'),'credits'=>$c->credits,'theory'=>'','exercise'=>'','practical'=>'','level'=>'','semester'=>''])->values()->toArray();

$defaultReq = !empty($spec->required_courses_data) ? $spec->required_courses_data : ($reqCourses ?: [['code'=>'','name'=>'','credits'=>'','theory'=>'','exercise'=>'','practical'=>'','level'=>'','semester'=>'']]);
$defaultTrn = !empty($spec->transitional_courses_data) ? $spec->transitional_courses_data : ($trnCourses ?: [['code'=>'','name'=>'','credits'=>'','theory'=>'','exercise'=>'','practical'=>'','level'=>'','semester'=>'']]);
$defaultElc = !empty($spec->elective_courses_data) ? $spec->elective_courses_data : ($elcCourses ?: [['code'=>'','name'=>'','credits'=>'','theory'=>'','exercise'=>'','practical'=>'','level'=>'','semester'=>'']]);

// Pre-build course contents from existing courses
$defaultContents = !empty($spec->course_contents_summary) ? $spec->course_contents_summary : $courses->map(fn($c)=>['code'=>$c->code,'name'=>$c->getTranslation('name','en'),'topics'=>$c->content->objectives ?? '','hours'=>$c->credits ?? ''])->values()->toArray();
if(empty($defaultContents)) $defaultContents = [['code'=>'','name'=>'','topics'=>'','hours'=>'']];

// Pre-build skill matrix from existing courses
$defaultMatrix = !empty($spec->skill_matrix_data) ? $spec->skill_matrix_data : $courses->map(fn($c)=>['course'=>$c->code.' - '.$c->getTranslation('name','en'),'knowledge'=>'','intellectual'=>'','professional'=>'','general'=>''])->values()->toArray();
if(empty($defaultMatrix)) $defaultMatrix = [['course'=>'','knowledge'=>'','intellectual'=>'','professional'=>'','general'=>'']];
@endphp

{{-- TAB 6: Course Tables --}}
<div id="t6" class="f13-panel" style="display:none"
     x-data="{
        req: {{ json_encode($defaultReq) }},
        trn: {{ json_encode($defaultTrn) }},
        elc: {{ json_encode($defaultElc) }},
        allCourses: {{ json_encode($courses->map(fn($c)=>['code'=>$c->code,'name'=>$c->getTranslation('name','en'),'credits'=>$c->credits])->values()) }}
     }">
    <h3>B-6: Course Curriculum Schedules</h3>
    <div class="f13-section-hint">💡 Courses added in the "Courses" section appear automatically. You can edit additional data (Theory/Practical hours, Level, Semester).</div>

    @foreach(['req'=>['Mandatory Courses','--pr','required_courses_data'],'trn'=>['Transitional Courses','--wa','transitional_courses_data'],'elc'=>['Elective Courses','--su','elective_courses_data']] as $k=>[$lbl,$clr,$fname])
    <h4 style="font-size:.9rem;color:var({{ $clr }});margin:1rem 0 .5rem">{{ $lbl }}</h4>
    <div style="overflow-x:auto;margin-bottom:1.5rem">
        <table class="f13-table">
            <thead><tr><th>Code</th><th>Course Name</th><th>Credits</th><th>Theory</th><th>Tutorials</th><th>Practical</th><th>Level</th><th>Semester</th><th style="width:40px"></th></tr></thead>
            <tbody>
                <template x-for="(c,i) in {{ $k }}" :key="'{{ $k }}'+i">
                    <tr>
                        <td><input :name="'{{ $fname }}['+i+'][code]'" x-model="c.code" style="width:80px"></td>
                        <td><input :name="'{{ $fname }}['+i+'][name]'" x-model="c.name"></td>
                        <td><input type="number" :name="'{{ $fname }}['+i+'][credits]'" x-model="c.credits" style="width:55px"></td>
                        <td><input type="number" :name="'{{ $fname }}['+i+'][theory]'" x-model="c.theory" style="width:55px"></td>
                        <td><input type="number" :name="'{{ $fname }}['+i+'][exercise]'" x-model="c.exercise" style="width:55px"></td>
                        <td><input type="number" :name="'{{ $fname }}['+i+'][practical]'" x-model="c.practical" style="width:55px"></td>
                        <td><input :name="'{{ $fname }}['+i+'][level]'" x-model="c.level" style="width:65px"></td>
                        <td><input :name="'{{ $fname }}['+i+'][semester]'" x-model="c.semester" style="width:55px"></td>
                        <td><button type="button" class="f13-btn-da" @click="{{ $k }}.splice(i,1)" x-show="{{ $k }}.length>1">✕</button></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
    <button type="button" class="f13-btn-sm" @click="{{ $k }}.push({code:'',name:'',credits:'',theory:'',exercise:'',practical:'',level:'',semester:''})">+ Add Course Manually</button>
    @endforeach
</div>

{{-- TAB 7: Course Contents --}}
<div id="t7" class="f13-panel" style="display:none"
     x-data="{items: {{ json_encode($defaultContents) }}}">
    <h3>B-7: Course Contents</h3>
    <div class="f13-section-hint">💡 Courses loaded automatically. Add main topics for each course.</div>
    <div style="overflow-x:auto">
        <table class="f13-table">
            <thead><tr><th style="width:80px">Code</th><th>Course Name</th><th>Main Topics</th><th style="width:65px">Hours</th><th style="width:40px"></th></tr></thead>
            <tbody>
                <template x-for="(c,i) in items" :key="'cc'+i">
                    <tr>
                        <td><input :name="'course_contents_summary['+i+'][code]'" x-model="c.code" style="width:80px"></td>
                        <td><input :name="'course_contents_summary['+i+'][name]'" x-model="c.name"></td>
                        <td><input :name="'course_contents_summary['+i+'][topics]'" x-model="c.topics"></td>
                        <td><input type="number" :name="'course_contents_summary['+i+'][hours]'" x-model="c.hours" style="width:60px"></td>
                        <td><button type="button" class="f13-btn-da" @click="items.splice(i,1)" x-show="items.length>1">✕</button></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
    <button type="button" class="f13-btn-sm" style="margin-top:.5rem" @click="items.push({code:'',name:'',topics:'',hours:''})">+ Add Course Manually</button>
</div>

{{-- TAB 8: Admission + Completion Rules --}}
<div id="t8" class="f13-panel" style="display:none"
     x-data="{
        adm: {{ json_encode($spec->admission_requirements ?? ['']) }},
        comp: {{ json_encode($spec->completion_rules ?? ['']) }}
     }">
    <h3>B-8: Admission Requirements &amp; B-9: Completion Rules</h3>
    <h4 style="font-size:.9rem;color:var(--pr);margin:0 0 .5rem">Program Admission Requirements</h4>
    <div class="f13-dyn-list" style="margin-bottom:1.5rem">
        <template x-for="(a,i) in adm" :key="'a'+i">
            <div class="dyn-row">
                <input class="f13-input" :name="'admission_requirements['+i+']'" x-model="adm[i]" placeholder="Enter requirement...">
                <button type="button" class="f13-btn-da" @click="adm.splice(i,1)" x-show="adm.length>1">✕</button>
            </div>
        </template>
        <button type="button" class="f13-btn-sm" @click="adm.push('')">+ Add Requirement</button>
    </div>
    <h4 style="font-size:.9rem;color:var(--su);margin:0 0 .5rem">Rules for Program Completion</h4>
    <div class="f13-dyn-list">
        <template x-for="(c,i) in comp" :key="'c'+i">
            <div class="dyn-row">
                <input class="f13-input" :name="'completion_rules['+i+']'" x-model="comp[i]" placeholder="Enter rule...">
                <button type="button" class="f13-btn-da" @click="comp.splice(i,1)" x-show="comp.length>1">✕</button>
            </div>
        </template>
        <button type="button" class="f13-btn-sm" @click="comp.push('')">+ Add Rule</button>
    </div>
</div>

{{-- TAB 9: Assessment + Evaluation --}}
@php
    $aIloKa = $spec->ilos_knowledge ?? [];
    $aIloIb = $spec->ilos_intellectual ?? [];
    $aIloPc = $spec->ilos_professional ?? [];
    $aIloGd = $spec->ilos_general ?? [];
@endphp
<div id="t9" class="f13-panel" style="display:none"
     x-data="{
        assess: {{ json_encode($spec->student_assessment_methods ?? [['method'=>'','measures'=>'']]) }},
        evalm: {{ json_encode($spec->program_evaluation_summary ?? [['evaluator'=>'','method'=>'','sample'=>'']]) }},
        iloKa: {{ json_encode($aIloKa) }},
        iloIb: {{ json_encode($aIloIb) }},
        iloPc: {{ json_encode($aIloPc) }},
        iloGd: {{ json_encode($aIloGd) }},
        toggleIlo(idx, code) {
            let val = this.assess[idx].measures || '';
            let arr = val ? val.split(',').map(s=>s.trim()).filter(Boolean) : [];
            let pos = arr.indexOf(code);
            if(pos > -1) { arr.splice(pos,1); } else { arr.push(code); }
            this.assess[idx].measures = arr.join(', ');
        },
        hasIlo(idx, code) {
            let val = this.assess[idx].measures || '';
            if(!val) return false;
            return val.split(',').map(s=>s.trim()).includes(code);
        }
     }">
    <h3>B-10: Student Assessment &amp; B-11: Program Evaluation</h3>
    <h4 style="font-size:.9rem;color:var(--pr);margin:0 0 .5rem">Student Assessment Methods</h4>
    <div class="f13-section-hint">?? Add each assessment method, then click the ILO codes to select which outcomes it measures. Colored = selected.</div>
    <table class="f13-table" style="margin-bottom:.5rem">
        <thead><tr><th style="width:220px">Assessment Method</th><th>Measured ILOs (click to select)</th><th style="width:40px"></th></tr></thead>
        <tbody>
            <template x-for="(a,i) in assess" :key="'as'+i">
                <tr>
                    <td style="vertical-align:top;padding-top:14px">
                        <input :name="'student_assessment_methods['+i+'][method]'" x-model="a.method" placeholder="e.g. Written Exam" style="width:100%">
                    </td>
                    <td>
                        <input type="hidden" :name="'student_assessment_methods['+i+'][measures]'" :value="a.measures">
                        <div style="display:flex;flex-wrap:wrap;gap:4px">
                            <template x-for="ilo in iloKa" :key="'ak'+i+ilo.code">
                                <span @click.prevent="toggleIlo(i,ilo.code)" :title="ilo.code+': '+(ilo.description||ilo.desc||'')"
                                      :class="hasIlo(i,ilo.code) ? 'mx-chip mx-on mx-blue' : 'mx-chip'"
                                      x-text="ilo.code" style="cursor:pointer"></span>
                            </template>
                            <template x-for="ilo in iloIb" :key="'ab'+i+ilo.code">
                                <span @click.prevent="toggleIlo(i,ilo.code)" :title="ilo.code+': '+(ilo.description||ilo.desc||'')"
                                      :class="hasIlo(i,ilo.code) ? 'mx-chip mx-on mx-green' : 'mx-chip'"
                                      x-text="ilo.code" style="cursor:pointer"></span>
                            </template>
                            <template x-for="ilo in iloPc" :key="'ac'+i+ilo.code">
                                <span @click.prevent="toggleIlo(i,ilo.code)" :title="ilo.code+': '+(ilo.description||ilo.desc||'')"
                                      :class="hasIlo(i,ilo.code) ? 'mx-chip mx-on mx-orange' : 'mx-chip'"
                                      x-text="ilo.code" style="cursor:pointer"></span>
                            </template>
                            <template x-for="ilo in iloGd" :key="'ad'+i+ilo.code">
                                <span @click.prevent="toggleIlo(i,ilo.code)" :title="ilo.code+': '+(ilo.description||ilo.desc||'')"
                                      :class="hasIlo(i,ilo.code) ? 'mx-chip mx-on mx-red' : 'mx-chip'"
                                      x-text="ilo.code" style="cursor:pointer"></span>
                            </template>
                        </div>
                    </td>
                    <td><button type="button" class="f13-btn-da" @click="assess.splice(i,1)" x-show="assess.length>1">?</button></td>
                </tr>
            </template>
        </tbody>
    </table>
    <button type="button" class="f13-btn-sm" @click="assess.push({method:'',measures:''})" style="margin-bottom:1.5rem">+ Add Method</button>

    <h4 style="font-size:.9rem;color:var(--su);margin:0 0 .5rem">Program Evaluation Methods</h4>
    <table class="f13-table">
        <thead><tr><th>Evaluator</th><th>Method</th><th>Sample</th><th style="width:40px"></th></tr></thead>
        <tbody>
            <template x-for="(e,i) in evalm" :key="'ev'+i">
                <tr>
                    <td><input :name="'program_evaluation_summary['+i+'][evaluator]'" x-model="e.evaluator" placeholder="Students"></td>
                    <td><input :name="'program_evaluation_summary['+i+'][method]'" x-model="e.method" placeholder="Surveys"></td>
                    <td><input :name="'program_evaluation_summary['+i+'][sample]'" x-model="e.sample" placeholder="All Students"></td>
                    <td><button type="button" class="f13-btn-da" @click="evalm.splice(i,1)" x-show="evalm.length>1">?</button></td>
                </tr>
            </template>
        </tbody>
    </table>
    <button type="button" class="f13-btn-sm" @click="evalm.push({evaluator:'',method:'',sample:''})">+ Add</button>
</div>
{{-- TAB 10: B-12 Skill Matrix --}}
@php
    $courseOptions = $courses->map(fn($c)=>['code'=>$c->code,'name'=>$c->getTranslation('name','en')])->values()->toArray();
    $mIloKa = $spec->ilos_knowledge ?? [];
    $mIloIb = $spec->ilos_intellectual ?? [];
    $mIloPc = $spec->ilos_professional ?? [];
    $mIloGd = $spec->ilos_general ?? [];
    $matrixData = !empty($spec->skill_matrix_data) ? $spec->skill_matrix_data : [['course'=>'','knowledge'=>'','intellectual'=>'','professional'=>'','general'=>'']];
@endphp
<div id="t10" class="f13-panel" style="display:none"
     x-data="{
        matrix: {{ json_encode($matrixData) }},
        iloKa: {{ json_encode($mIloKa) }},
        iloIb: {{ json_encode($mIloIb) }},
        iloPc: {{ json_encode($mIloPc) }},
        iloGd: {{ json_encode($mIloGd) }},
        toggle(idx, field, code) {
            let val = this.matrix[idx][field] || '';
            let arr = val ? val.split(',').map(s=>s.trim()).filter(Boolean) : [];
            let pos = arr.indexOf(code);
            if(pos > -1) { arr.splice(pos,1); } else { arr.push(code); }
            this.matrix[idx][field] = arr.join(',');
        },
        has(idx, field, code) {
            let val = this.matrix[idx][field] || '';
            if(!val) return false;
            return val.split(',').map(s=>s.trim()).includes(code);
        },
        addRow() { this.matrix.push({course:'',knowledge:'',intellectual:'',professional:'',general:''}); }
     }">
    <h3>B-12: Knowledge and Skills Matrix</h3>
    <div class="f13-section-hint">?? Select a course then <strong>click the ILO codes</strong> to select outcomes. Colored = selected. Hover for description.</div>

    <template x-if="iloKa.length===0 && iloIb.length===0 && iloPc.length===0 && iloGd.length===0">
        <div style="background:#fef3c7;border:1px solid #fde68a;padding:.75rem;border-radius:.4rem;color:#92400e;font-size:.85rem;margin-bottom:1rem">
            ? No ILOs saved yet. Go to tab <strong>"B-2 Outcomes"</strong> first.
        </div>
    </template>

    <div style="overflow-x:auto">
        <table class="f13-table">
            <thead>
                <tr>
                    <th style="min-width:200px">Course</th>
                    <th>Knowledge &amp; Understanding (A)</th>
                    <th>Intellectual Skills (B)</th>
                    <th>Professional Skills (C)</th>
                    <th>General Skills (D)</th>
                    <th style="width:40px"></th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(m,i) in matrix" :key="'mx'+i">
                    <tr>
                        <td>
                            <select :name="'skill_matrix_data['+i+'][course]'" x-model="matrix[i].course"
                                    style="width:100%;padding:.35rem .5rem;border:1px solid var(--bd);border-radius:.3rem;font-size:.8rem;background:#fff">
                                <option value="">-- Select --</option>
                                @foreach($courseOptions as $co)
                                    <option value="{{ $co['code'] }} - {{ $co['name'] }}">{{ $co['code'] }} - {{ $co['name'] }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="hidden" :name="'skill_matrix_data['+i+'][knowledge]'" :value="matrix[i].knowledge">
                            <div style="display:flex;flex-wrap:wrap;gap:4px">
                                <template x-for="ilo in iloKa" :key="'k'+i+ilo.code">
                                    <span @click.prevent.stop="toggle(i,'knowledge',ilo.code)"
                                          :class="has(i,'knowledge',ilo.code) ? 'mx-chip mx-on mx-blue' : 'mx-chip'"
                                          x-text="ilo.code" :title="ilo.description||ilo.desc||''"></span>
                                </template>
                            </div>
                        </td>
                        <td>
                            <input type="hidden" :name="'skill_matrix_data['+i+'][intellectual]'" :value="matrix[i].intellectual">
                            <div style="display:flex;flex-wrap:wrap;gap:4px">
                                <template x-for="ilo in iloIb" :key="'b'+i+ilo.code">
                                    <span @click.prevent.stop="toggle(i,'intellectual',ilo.code)"
                                          :class="has(i,'intellectual',ilo.code) ? 'mx-chip mx-on mx-green' : 'mx-chip'"
                                          x-text="ilo.code" :title="ilo.description||ilo.desc||''"></span>
                                </template>
                            </div>
                        </td>
                        <td>
                            <input type="hidden" :name="'skill_matrix_data['+i+'][professional]'" :value="matrix[i].professional">
                            <div style="display:flex;flex-wrap:wrap;gap:4px">
                                <template x-for="ilo in iloPc" :key="'p'+i+ilo.code">
                                    <span @click.prevent.stop="toggle(i,'professional',ilo.code)"
                                          :class="has(i,'professional',ilo.code) ? 'mx-chip mx-on mx-orange' : 'mx-chip'"
                                          x-text="ilo.code" :title="ilo.description||ilo.desc||''"></span>
                                </template>
                            </div>
                        </td>
                        <td>
                            <input type="hidden" :name="'skill_matrix_data['+i+'][general]'" :value="matrix[i].general">
                            <div style="display:flex;flex-wrap:wrap;gap:4px">
                                <template x-for="ilo in iloGd" :key="'g'+i+ilo.code">
                                    <span @click.prevent.stop="toggle(i,'general',ilo.code)"
                                          :class="has(i,'general',ilo.code) ? 'mx-chip mx-on mx-red' : 'mx-chip'"
                                          x-text="ilo.code" :title="ilo.description||ilo.desc||''"></span>
                                </template>
                            </div>
                        </td>
                        <td><button type="button" class="f13-btn-da" @click="matrix.splice(i,1)" x-show="matrix.length>1">?</button></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
    <button type="button" class="f13-btn-sm" style="margin-top:.5rem" @click="addRow()">+ Add Row</button>
</div>
{{-- TAB 11: Signature --}}
<div id="t11" class="f13-panel" style="display:none">
    <h3>Signature and Approval</h3>
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem">
        <div class="f13-fg"><label>Program Coordinator Name</label><input class="f13-input" name="signatory_name" value="{{ old('signatory_name',$spec->signatory_name ?? auth()->user()->name) }}"></div>
        <div class="f13-fg"><label>Job Title</label><input class="f13-input" name="signatory_title" value="{{ old('signatory_title',$spec->signatory_title ?? 'Department Head') }}"></div>
        <div class="f13-fg"><label>Date</label><input type="date" class="f13-input" name="signatory_date" value="{{ old('signatory_date', optional($spec->signatory_date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}"></div>
    </div>
</div>
