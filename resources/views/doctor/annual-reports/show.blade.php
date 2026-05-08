@extends(Auth::user()->hasRole('department_head') ? 'layouts.department-head' : 'layouts.doctor')

@php
    $rtePrefix = Auth::user()->hasRole('department_head') ? 'dh.my-annual-report' : 'doctor.annual-reports';
@endphp

@section('page_title', 'Annual Report — ' . $report->academic_year)

@push('head')
<style>
    :root {
        --rpt-primary: #4f46e5;
        --rpt-primary-light: #eef2ff;
        --rpt-border: #e2e8f0;
        --rpt-bg: #f8fafc;
        --rpt-text: #1e293b;
        --rpt-text-light: #64748b;
    }
    .rpt-wrap { max-width: 1020px; margin: 0 auto; font-family: 'Inter', system-ui, sans-serif; }
    .rpt-header { background: white; border-radius: 16px; border: 1px solid var(--rpt-border); padding: 24px 28px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
    .rpt-header h2 { margin: 0; font-size: 20px; font-weight: 800; color: #0f172a; }
    .rpt-header p  { margin: 4px 0 0; font-size: 13px; color: var(--rpt-text-light); }

    .rpt-tabs { display: flex; gap: 6px; background: #f1f5f9; padding: 6px; border-radius: 12px; border: 1px solid var(--rpt-border); margin-bottom: 20px; overflow-x: auto; }
    .tab-btn { flex: 1; min-width: 120px; padding: 11px 10px; border: none; background: transparent; border-radius: 8px; font-size: 13px; font-weight: 600; color: var(--rpt-text-light); cursor: pointer; transition: all 0.2s; display: flex; flex-direction: column; align-items: center; gap: 4px; white-space: nowrap; }
    .tab-btn i { width: 18px; height: 18px; }
    .tab-btn:hover  { background: rgba(255,255,255,0.6); color: var(--rpt-primary); }
    .tab-btn.active { background: white; color: var(--rpt-primary); box-shadow: 0 2px 8px rgba(0,0,0,0.06); }

    .rpt-card { background: white; border-radius: 16px; border: 1px solid var(--rpt-border); padding: 32px; margin-bottom: 20px; min-height: 380px; }
    .sec-head  { display: flex; align-items: center; gap: 12px; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #f1f5f9; }
    .sec-head h3 { margin: 0; font-size: 17px; font-weight: 700; color: #0f172a; }
    .sec-icon  { width: 40px; height: 40px; border-radius: 10px; background: var(--rpt-primary-light); color: var(--rpt-primary); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

    .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .info-field { display: flex; flex-direction: column; gap: 6px; }
    .info-field label { font-size: 12px; font-weight: 700; color: var(--rpt-text-light); text-transform: uppercase; letter-spacing: 0.4px; }
    .rpt-input { padding: 10px 14px; border: 1.5px solid var(--rpt-border); border-radius: 8px; font-size: 14px; color: var(--rpt-text); transition: all 0.2s; background: white; font-family: inherit; }
    .rpt-input:focus { outline: none; border-color: var(--rpt-primary); box-shadow: 0 0 0 3px rgba(79,70,229,0.1); }

    .dyn-table-wrap { margin-bottom: 28px; }
    .dyn-table-label { font-size: 14px; font-weight: 700; color: #334155; margin-bottom: 12px; display: block; }
    .dyn-table { width: 100%; border-collapse: collapse; }
    .dyn-table th { background: #f8fafc; padding: 10px 12px; text-align: left; font-size: 12px; font-weight: 700; color: #64748b; border: 1px solid var(--rpt-border); }
    .dyn-table td { padding: 8px 10px; border: 1px solid var(--rpt-border); vertical-align: middle; }
    .dyn-table td input { width: 100%; border: none; outline: none; font-size: 14px; background: transparent; font-family: inherit; color: var(--rpt-text); }
    .dyn-table td input:focus { background: #fafbff; border-radius: 4px; }
    .btn-del-row { background: none; border: none; cursor: pointer; color: #ef4444; padding: 4px; border-radius: 4px; display: flex; }
    .btn-del-row:hover { background: #fef2f2; }
    .btn-add-row { width: 100%; padding: 10px; border: 2px dashed #cbd5e1; background: transparent; border-radius: 8px; color: #64748b; font-weight: 600; font-size: 13px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 8px; }
    .btn-add-row:hover { background: #f1f5f9; border-color: #94a3b8; color: #334155; }

    .yn-list { display: grid; gap: 10px; }
    .yn-item { display: flex; align-items: center; justify-content: space-between; padding: 14px 18px; background: var(--rpt-bg); border-radius: 10px; border: 1px solid var(--rpt-border); }
    .yn-item label { font-size: 14px; font-weight: 600; color: var(--rpt-text); flex: 1; }
    .yn-toggle { display: flex; gap: 6px; }
    .yn-btn { padding: 6px 16px; border-radius: 6px; border: 1.5px solid var(--rpt-border); font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.15s; background: white; color: var(--rpt-text-light); }
    .yn-btn.yes.active { background: #10b981; border-color: #10b981; color: white; }
    .yn-btn.no.active  { background: #ef4444; border-color: #ef4444; color: white; }

    .count-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .count-card { background: var(--rpt-bg); border: 1px solid var(--rpt-border); border-radius: 12px; padding: 16px; text-align: center; }
    .count-card label { display: block; font-size: 12px; font-weight: 700; color: var(--rpt-text-light); margin-bottom: 10px; line-height: 1.4; }
    .count-input { width: 70px; padding: 8px; text-align: center; border: 1.5px solid var(--rpt-border); border-radius: 8px; font-size: 22px; font-weight: 800; color: var(--rpt-primary); background: white; }
    .count-input:focus { outline: none; border-color: var(--rpt-primary); }

    .rpt-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 28px; padding-top: 20px; border-top: 1px solid #f1f5f9; }
    .btn-main { padding: 12px 24px; border-radius: 10px; font-weight: 700; font-size: 14px; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px; border: none; text-decoration: none; }
    .btn-save   { background: #1e293b; color: white; }
    .btn-save:hover { background: #0f172a; transform: translateY(-1px); }
    .btn-submit { background: #10b981; color: white; }
    .btn-submit:hover { background: #059669; }
    .btn-pdf    { background: white; color: #334155; border: 1.5px solid var(--rpt-border); }
    .btn-pdf:hover { background: var(--rpt-bg); }
    .sig-wrap { display: flex; align-items: center; gap: 12px; }
    .sig-wrap label { font-size: 13px; font-weight: 700; color: var(--rpt-text); white-space: nowrap; }

    .rpt-textarea { width: 100%; padding: 14px; border: 1.5px solid var(--rpt-border); border-radius: 10px; font-size: 14px; color: var(--rpt-text); font-family: inherit; resize: vertical; min-height: 120px; box-sizing: border-box; }
    .rpt-textarea:focus { outline: none; border-color: var(--rpt-primary); box-shadow: 0 0 0 3px rgba(79,70,229,0.1); }

    [x-cloak] { display: none !important; }
</style>
@endpush

@section(Auth::user()->hasRole('department_head') ? 'dh_content' : 'doctor_content')
<div class="rpt-wrap" x-data="annualReportEditor()" x-init="init()" x-cloak>

    {{-- Header --}}
    <div class="rpt-header">
        <div>
            <h2>Annual Faculty Report</h2>
            <p>Annual Report for Faculty Member — {{ $report->academic_year }} &bull; {{ Auth::user()->name }}</p>
        </div>
        <div style="display:flex;gap:10px;">
            @if(!isset($isNew) || !$isNew)
            <a href="{{ route($rtePrefix.'.pdf', $report) }}" target="_blank" class="btn-main btn-pdf">
                <i data-lucide="printer"></i> Print PDF
            </a>
            @endif
            @if(in_array($report->status, ['draft', 'rejected', '']))
            <button type="button" @click="saveDraft()" class="btn-main btn-save" :disabled="saving">
                <i data-lucide="save" x-show="!saving"></i>
                <span x-text="saving ? 'Saving...' : 'Save Draft'"></span>
            </button>
            @endif
        </div>
    </div>

    {{-- Rejection Notice --}}
    @if($report->status == 'rejected')
    <div style="background:#fef2f2;border:1px solid #fecaca;padding:14px 18px;border-radius:10px;margin-bottom:18px;color:#991b1b;font-size:14px;">
        <strong style="display:flex;align-items:center;gap:6px;margin-bottom:4px;"><i data-lucide="alert-circle" style="width:16px;"></i> Revisions Required</strong>
        {{ $report->rejection_reason }}
    </div>
    @endif

    {{-- Tabs --}}
    <div class="rpt-tabs">
        <button class="tab-btn" :class="tab===0?'active':''" @click="tab=0">
            <i data-lucide="user"></i><span>Basic Info</span>
        </button>
        <button class="tab-btn" :class="tab===1?'active':''" @click="tab=1">
            <i data-lucide="book-open"></i><span>Teaching</span>
        </button>
        <button class="tab-btn" :class="tab===2?'active':''" @click="tab=2">
            <i data-lucide="graduation-cap"></i><span>Postgraduate</span>
        </button>
        <button class="tab-btn" :class="tab===3?'active':''" @click="tab=3">
            <i data-lucide="flask-conical"></i><span>Research</span>
        </button>
        <button class="tab-btn" :class="tab===4?'active':''" @click="tab=4">
            <i data-lucide="building-2"></i><span>Service</span>
        </button>
        <button class="tab-btn" :class="tab===5?'active':''" @click="tab=5">
            <i data-lucide="trending-up"></i><span>Development</span>
        </button>
    </div>

    {{-- TAB 0: Basic Info --}}
    <div class="rpt-card" x-show="tab===0" x-transition>
        <div class="sec-head">
            <div class="sec-icon"><i data-lucide="user"></i></div>
            <h3>Basic Information</h3>
        </div>
        @php
            $user    = Auth::user();
            $dept    = $user->department;
            $faculty = $dept?->faculty;
            $univ    = $faculty?->university;
        @endphp
        <div class="info-grid" style="margin-bottom:20px;">
            <div class="info-field">
                <label>University</label>
                <div class="rpt-input" style="background:#f8fafc;color:#64748b;">{{ $univ ? $univ->getTranslation('name', 'en') : 'Delta University' }}</div>
            </div>
            <div class="info-field">
                <label>Faculty</label>
                <div class="rpt-input" style="background:#f8fafc;color:#64748b;">{{ $faculty ? $faculty->getTranslation('name', 'en') : '—' }}</div>
            </div>
        </div>
        <div class="info-grid">
            <div class="info-field">
                <label>Full Name</label>
                <div class="rpt-input" style="background:#f8fafc;color:#64748b;">{{ $user->name }}</div>
            </div>
            <div class="info-field">
                <label>Department</label>
                <div class="rpt-input" style="background:#f8fafc;color:#64748b;">{{ $dept ? $dept->getTranslation('name', 'en') : '—' }}</div>
            </div>
            <div class="info-field">
                <label>Specialization</label>
                <input class="rpt-input" x-model="rpt.specialization" placeholder="Enter your specialization">
            </div>
            <div class="info-field">
                <label>Academic Year</label>
                <input class="rpt-input" x-model="rpt.academic_year" placeholder="e.g. 2025-2026">
            </div>
            <div class="info-field">
                <label>Report Number</label>
                <input class="rpt-input" x-model="rpt.report_number" placeholder="Optional report number">
            </div>
        </div>
    </div>

    {{-- TAB 1: Teaching (Undergraduate) --}}
    <div class="rpt-card" x-show="tab===1" x-transition>
        <div class="sec-head">
            <div class="sec-icon"><i data-lucide="book-open"></i></div>
            <h3>Section 1: Teaching Participation (Undergraduate)</h3>
        </div>

        <div class="dyn-table-wrap">
            <span class="dyn-table-label">Courses Taught This Academic Year</span>
            @if(count($assignedCourses))
            <div style="margin-bottom:10px;padding:10px 14px;background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;font-size:13px;color:#0369a1;">
                <strong>Your assigned courses this year — click to add:</strong>
                @foreach($assignedCourses as $ac)
                    <span style="margin:0 6px;cursor:pointer;text-decoration:underline;" @click="addAssignedCourse('{{ $ac['code'] }}', '{{ $ac['name'] }}')">{{ $ac['code'] }} — {{ $ac['name'] }}</span>
                @endforeach
            </div>
            @endif
            <table class="dyn-table">
                <thead>
                    <tr>
                        <th style="width:48px;">#</th>
                        <th>Course Name</th>
                        <th style="width:160px;">Course Code</th>
                        <th style="width:44px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(c, i) in rpt.undergraduate_courses" :key="i">
                        <tr>
                            <td style="text-align:center;color:#94a3b8;font-size:12px;" x-text="i+1"></td>
                            <td><input x-model="c.name" placeholder="Course name"></td>
                            <td><input x-model="c.code" placeholder="Code"></td>
                            <td>
                                <button type="button" class="btn-del-row" @click="rpt.undergraduate_courses.splice(i,1)">
                                    <i data-lucide="trash-2" style="width:15px;height:15px;"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <button type="button" class="btn-add-row" @click="rpt.undergraduate_courses.push({name:'',code:''});$nextTick(()=>lucide.createIcons())">
                <i data-lucide="plus"></i> Add Course
            </button>
        </div>

        <span class="dyn-table-label" style="margin-top:8px;">Yes / No Questions</span>
        <div class="yn-list">
            <template x-for="(q, idx) in ynQuestions" :key="idx">
                <div class="yn-item">
                    <label x-text="q.label"></label>
                    <div class="yn-toggle">
                        <button type="button" class="yn-btn yes" :class="rpt[q.key]===true?'active':''" @click="rpt[q.key]=true">Yes</button>
                        <button type="button" class="yn-btn no"  :class="rpt[q.key]===false?'active':''" @click="rpt[q.key]=false">No</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- TAB 2: Postgraduate --}}
    <div class="rpt-card" x-show="tab===2" x-transition>
        <div class="sec-head">
            <div class="sec-icon"><i data-lucide="graduation-cap"></i></div>
            <h3>Section 2: Postgraduate Teaching</h3>
        </div>
        <div class="dyn-table-wrap">
            <span class="dyn-table-label">Postgraduate Courses Taught</span>
            <table class="dyn-table">
                <thead>
                    <tr>
                        <th style="width:48px;">#</th>
                        <th>Course Name</th>
                        <th style="width:160px;">Course Code</th>
                        <th style="width:44px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(c, i) in rpt.postgraduate_courses" :key="i">
                        <tr>
                            <td style="text-align:center;color:#94a3b8;font-size:12px;" x-text="i+1"></td>
                            <td><input x-model="c.name" placeholder="Course name"></td>
                            <td><input x-model="c.code" placeholder="Code"></td>
                            <td>
                                <button type="button" class="btn-del-row" @click="rpt.postgraduate_courses.splice(i,1)">
                                    <i data-lucide="trash-2" style="width:15px;height:15px;"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <button type="button" class="btn-add-row" @click="rpt.postgraduate_courses.push({name:'',code:''});$nextTick(()=>lucide.createIcons())">
                <i data-lucide="plus"></i> Add Postgraduate Course
            </button>
        </div>
    </div>

    {{-- TAB 3: Scientific Production --}}
    <div class="rpt-card" x-show="tab===3" x-transition>
        <div class="sec-head">
            <div class="sec-icon"><i data-lucide="flask-conical"></i></div>
            <h3>Section 3: Scientific Production & Intellectual Contributions</h3>
        </div>
        <div class="count-grid">
            <div class="count-card">
                <label>Published or Accepted Research Papers</label>
                <input type="number" class="count-input" x-model.number="rpt.published_research_count" min="0">
            </div>
            <div class="count-card">
                <label>Authored Books</label>
                <input type="number" class="count-input" x-model.number="rpt.authored_books_count" min="0">
            </div>
            <div class="count-card">
                <label>Translated Books</label>
                <input type="number" class="count-input" x-model.number="rpt.translated_books_count" min="0">
            </div>
            <div class="count-card">
                <label>Supervised Theses / Dissertations</label>
                <input type="number" class="count-input" x-model.number="rpt.supervised_theses_count" min="0">
            </div>
            <div class="count-card">
                <label>Research Projects</label>
                <input type="number" class="count-input" x-model.number="rpt.research_projects_count" min="0">
            </div>
            <div class="count-card">
                <label>Seminars & Workshops</label>
                <input type="number" class="count-input" x-model.number="rpt.seminars_count" min="0">
            </div>
            <div class="count-card">
                <label>Conferences</label>
                <input type="number" class="count-input" x-model.number="rpt.conferences_count" min="0">
            </div>
        </div>
    </div>

    {{-- TAB 4: University Development & Community Service --}}
    <div class="rpt-card" x-show="tab===4" x-transition>
        <div class="sec-head">
            <div class="sec-icon"><i data-lucide="building-2"></i></div>
            <h3>Section 4: University Development & Community Service</h3>
        </div>

        <div class="dyn-table-wrap">
            <span class="dyn-table-label">A. University Development (Committees & Projects)</span>
            <table class="dyn-table">
                <thead>
                    <tr>
                        <th style="width:48px;">#</th>
                        <th>Committee or Project</th>
                        <th style="width:180px;">Entity</th>
                        <th style="width:44px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(c, i) in rpt.university_committees" :key="i">
                        <tr>
                            <td style="text-align:center;color:#94a3b8;font-size:12px;" x-text="i+1"></td>
                            <td><input x-model="c.name" placeholder="Committee or project name"></td>
                            <td><input x-model="c.entity" placeholder="Entity / Department"></td>
                            <td>
                                <button type="button" class="btn-del-row" @click="rpt.university_committees.splice(i,1)">
                                    <i data-lucide="trash-2" style="width:15px;height:15px;"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <button type="button" class="btn-add-row" @click="rpt.university_committees.push({name:'',entity:''});$nextTick(()=>lucide.createIcons())">
                <i data-lucide="plus"></i> Add Committee / Project
            </button>
        </div>

        <div class="dyn-table-wrap">
            <span class="dyn-table-label">B. Community Service</span>
            <table class="dyn-table">
                <thead>
                    <tr>
                        <th style="width:48px;">#</th>
                        <th>Activity</th>
                        <th style="width:180px;">Activity Type</th>
                        <th style="width:44px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(a, i) in rpt.community_activities" :key="i">
                        <tr>
                            <td style="text-align:center;color:#94a3b8;font-size:12px;" x-text="i+1"></td>
                            <td><input x-model="a.activity" placeholder="Activity description"></td>
                            <td><input x-model="a.type" placeholder="Activity type"></td>
                            <td>
                                <button type="button" class="btn-del-row" @click="rpt.community_activities.splice(i,1)">
                                    <i data-lucide="trash-2" style="width:15px;height:15px;"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <button type="button" class="btn-add-row" @click="rpt.community_activities.push({activity:'',type:''});$nextTick(()=>lucide.createIcons())">
                <i data-lucide="plus"></i> Add Activity
            </button>
        </div>
    </div>

    {{-- TAB 5: Performance Development --}}
    <div class="rpt-card" x-show="tab===5" x-transition>
        <div class="sec-head">
            <div class="sec-icon"><i data-lucide="trending-up"></i></div>
            <h3>Section 5: Performance Development</h3>
        </div>
        <div>
            <label style="font-size:14px;font-weight:700;color:#334155;display:block;margin-bottom:10px;">Performance & Capacity Development Areas</label>
            <textarea class="rpt-textarea" x-model="rpt.performance_development"
                placeholder="Describe the areas you have developed or plan to develop in terms of performance and capacity during this academic year..."></textarea>
        </div>
    </div>

    {{-- Footer Actions --}}
    <div class="rpt-card" style="padding:20px 28px;min-height:auto;">
        <div class="rpt-footer">
            <div class="sig-wrap">
                <label>Signature:</label>
                <input class="rpt-input" style="width:220px;" x-model="rpt.signatory_name" placeholder="Full name">
                <input type="date" class="rpt-input" style="width:160px;" x-model="rpt.signatory_date">
            </div>
            <div style="display:flex;gap:10px;">
                @if(in_array($report->status ?? 'draft', ['draft', 'rejected', '']))
                <form id="submitForm"
                    action="{{ isset($isNew) && $isNew ? route($rtePrefix.'.store') : route($rtePrefix.'.submit', $report) }}"
                    method="POST" style="display:inline;">
                    @csrf
                    @if(!isset($isNew) || !$isNew) @method('POST') @endif
                    @if(isset($isNew) && $isNew)
                    <input type="hidden" name="academic_year" :value="rpt.academic_year">
                    @endif
                    <button type="button" class="btn-main btn-submit" @click="submitReport()" :disabled="saving">
                        <i data-lucide="send"></i>
                        <span>{{ isset($isNew) && $isNew ? 'Create & Submit' : 'Submit for Review' }}</span>
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function annualReportEditor() {
    return {
        tab: 0,
        saving: false,
        isNew: @json(isset($isNew) && $isNew),
        ynQuestions: [
            { key: 'described_courses',        label: 'Did you submit a course description for these courses?' },
            { key: 'submitted_course_reports',  label: 'Did you submit a course report for these courses?' },
            { key: 'converted_to_elearning',   label: 'Did you convert any course to an e-learning course?' },
            { key: 'submitted_annual_plan',    label: 'Did you submit your annual plan for this year?' },
            { key: 'has_cv_online',            label: 'Do you have an online CV on the web?' },
        ],
        rpt: {
            academic_year:            @json($report->academic_year ?? date('Y').'-'.(date('Y')+1)),
            report_number:            @json($report->report_number ?? ''),
            specialization:           @json($report->user->specialization ?? ''),
            undergraduate_courses:    @json($report->undergraduate_courses ?? []),
            described_courses:        @json($report->described_courses ?? null),
            submitted_course_reports: @json($report->submitted_course_reports ?? null),
            converted_to_elearning:   @json($report->converted_to_elearning ?? null),
            submitted_annual_plan:    @json($report->submitted_annual_plan ?? null),
            has_cv_online:            @json($report->has_cv_online ?? null),
            postgraduate_courses:     @json($report->postgraduate_courses ?? []),
            published_research_count: @json($report->published_research_count ?? 0),
            authored_books_count:     @json($report->authored_books_count ?? 0),
            translated_books_count:   @json($report->translated_books_count ?? 0),
            supervised_theses_count:  @json($report->supervised_theses_count ?? 0),
            research_projects_count:  @json($report->research_projects_count ?? 0),
            seminars_count:           @json($report->seminars_count ?? 0),
            conferences_count:        @json($report->conferences_count ?? 0),
            university_committees:    @json($report->university_committees ?? []),
            community_activities:     @json($report->community_activities ?? []),
            performance_development:  @json($report->performance_development ?? ''),
            signatory_name:           @json($report->signatory_name ?? Auth::user()->name),
            signatory_date:           @json($report->signatory_date ? $report->signatory_date->format('Y-m-d') : date('Y-m-d')),
        },

        init() { lucide.createIcons(); },

        addAssignedCourse(code, name) {
            this.rpt.undergraduate_courses.push({ name: name, code: code });
            this.$nextTick(() => lucide.createIcons());
        },

        async saveDraft() {
            this.saving = true;
            @if(!isset($isNew) || !$isNew)
            try {
                const res = await fetch("{{ route($rtePrefix.'.update', $report) }}", {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify(this.rpt)
                });
                this.showToast(res.ok ? 'Saved successfully ✓' : 'Save failed', res.ok ? '#10b981' : '#ef4444');
            } catch(e) {
                this.showToast('Connection error', '#ef4444');
            } finally {
                this.saving = false;
            }
            @else
            this.saving = false;
            this.showToast('Create the report first via the Submit button', '#f59e0b');
            @endif
        },

        async submitReport() {
            if (!confirm('Are you sure you want to submit this report for review?')) return;
            @if(!isset($isNew) || !$isNew)
            this.saving = true;
            try {
                await fetch("{{ route($rtePrefix.'.update', $report) }}", {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify(this.rpt)
                });
            } catch(e) {}
            document.getElementById('submitForm').submit();
            @else
            document.getElementById('submitForm').submit();
            @endif
        },

        showToast(msg, color) {
            const el = document.createElement('div');
            el.innerText = msg;
            el.style.cssText = `position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:${color};color:white;padding:12px 24px;border-radius:10px;font-weight:700;font-size:14px;z-index:9999;box-shadow:0 4px 12px rgba(0,0,0,0.15);`;
            document.body.appendChild(el);
            setTimeout(() => el.remove(), 3000);
        }
    };
}
</script>
@endpush
@endsection
