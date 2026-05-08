@extends(Auth::user()->hasRole('department_head') ? 'layouts.department-head' : 'layouts.doctor')

@section('page_title', 'Annual Academic Plan - ' . $plan->academic_year)

@push('head')
<style>
    :root {
        --plan-primary: #4f46e5;
        --plan-primary-light: #eef2ff;
        --plan-bg: #f8fafc;
        --plan-card-bg: #ffffff;
        --plan-text: #1e293b;
        --plan-text-light: #64748b;
        --plan-border: #e2e8f0;
    }

    .plan-container {
        max-width: 1000px;
        margin: 0 auto;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: var(--plan-text);
    }

    /* Header Styling */
    .plan-header {
        background: white;
        padding: 24px;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid var(--plan-border);
    }

    .plan-title h2 { margin: 0; font-size: 20px; font-weight: 800; color: #0f172a; }
    .plan-title p { margin: 4px 0 0; font-size: 14px; color: var(--plan-text-light); }

    /* Tabs Styling - Cleaner Side or Top */
    .plan-nav {
        display: flex;
        gap: 8px;
        margin-bottom: 24px;
        background: #f1f5f9;
        padding: 6px;
        border-radius: 12px;
        border: 1px solid var(--plan-border);
    }

    .nav-btn {
        flex: 1;
        padding: 12px;
        border: none;
        background: transparent;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        color: var(--plan-text-light);
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .nav-btn i { width: 20px; height: 20px; }
    .nav-btn:hover { background: rgba(255,255,255,0.5); color: var(--plan-primary); }
    .nav-btn.active { background: white; color: var(--plan-primary); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }

    /* Card Styling */
    .plan-card {
        background: var(--plan-card-bg);
        border-radius: 16px;
        border: 1px solid var(--plan-border);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        padding: 32px;
        margin-bottom: 24px;
        min-height: 400px;
    }

    .section-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .section-head h3 { margin: 0; font-size: 18px; font-weight: 700; color: #0f172a; }
    .section-icon { 
        width: 40px; height: 40px; border-radius: 10px; 
        display: flex; align-items: center; justify-content: center;
        background: var(--plan-primary-light); color: var(--plan-primary);
    }

    /* Dynamic Row Styling */
    .row-group { margin-bottom: 32px; }
    .row-label { font-size: 14px; font-weight: 700; color: #334155; margin-bottom: 12px; display: block; }
    
    .data-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
        padding: 20px;
        background: #f8fafc;
        border-radius: 12px;
        margin-bottom: 12px;
        border: 1px solid var(--plan-border);
        position: relative;
    }

    .data-row-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }

    .input-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .input-field label { font-size: 12px; font-weight: 600; color: var(--plan-text-light); text-transform: uppercase; letter-spacing: 0.5px; }
    
    .plan-input {
        padding: 10px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        color: var(--plan-text);
        transition: all 0.2s;
        background: white;
    }

    .plan-input:focus { outline: none; border-color: var(--plan-primary); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }

    .btn-remove {
        position: absolute;
        top: -8px;
        right: -8px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #ef4444;
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.3);
    }

    .btn-add {
        width: 100%;
        padding: 12px;
        border: 2px dashed #cbd5e1;
        background: transparent;
        border-radius: 12px;
        color: #64748b;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-add:hover { background: #f1f5f9; border-color: #94a3b8; color: #334155; }

    /* Action Buttons */
    .actions-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 32px;
    }

    .btn-main {
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 8px;
        border: none;
    }

    .btn-save { background: #1e293b; color: white; }
    .btn-save:hover { background: #0f172a; transform: translateY(-1px); }
    
    .btn-submit { background: #10b981; color: white; }
    .btn-submit:hover { background: #059669; transform: translateY(-1px); }

    .btn-preview { background: white; color: #334155; border: 1px solid #e2e8f0; }
    .btn-preview:hover { background: #f8fafc; }

    [x-cloak] { display: none !important; }
</style>
@endpush

@section(Auth::user()->hasRole('department_head') ? 'dh_content' : 'doctor_content')
<div class="plan-container" x-data="annualPlanEditor()" x-init="init()" x-cloak>
    
    {{-- Top Header --}}
    <div class="plan-header">
        <div class="plan-title">
            <h2>Annual Academic Plan</h2>
            <p>{{ $plan->academic_year }} • {{ Auth::user()->name }}</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('doctor.annual-plans.preview', $plan) }}" target="_blank" class="btn-main btn-preview">
                <i data-lucide="printer"></i> Preview
            </a>
            @if(in_array($plan->status, ['draft', 'rejected']))
                <button type="button" @click="saveDraft()" class="btn-main btn-save" :disabled="saving">
                    <i data-lucide="save" x-show="!saving"></i>
                    <span x-text="saving ? 'Saving...' : 'Save Draft'"></span>
                </button>
            @endif
        </div>
    </div>

    {{-- Status Alert for Rejection --}}
    @if($plan->status == 'rejected')
        <div style="background: #fef2f2; border: 1px solid #fecaca; padding: 16px; border-radius: 12px; margin-bottom: 24px; color: #991b1b;">
            <div style="font-weight: 800; display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                <i data-lucide="alert-circle" style="width:18px;"></i> Revisions Required
            </div>
            <p style="margin: 0; font-size: 14px;">{{ $plan->rejection_reason }}</p>
        </div>
    @endif

    {{-- Modern Navigation Tabs --}}
    <div class="plan-nav">
        <button class="nav-btn" :class="activeTab === 1 ? 'active' : ''" @click="activeTab = 1">
            <i data-lucide="book-open"></i>
            <span>Teaching</span>
        </button>
        <button class="nav-btn" :class="activeTab === 2 ? 'active' : ''" @click="activeTab = 2">
            <i data-lucide="search"></i>
            <span>Research</span>
        </button>
        <button class="nav-btn" :class="activeTab === 3 ? 'active' : ''" @click="activeTab = 3">
            <i data-lucide="users"></i>
            <span>Service</span>
        </button>
        <button class="nav-btn" :class="activeTab === 4 ? 'active' : ''" @click="activeTab = 4">
            <i data-lucide="trending-up"></i>
            <span>Development</span>
        </button>
    </div>

    {{-- Main Card Content --}}
    <div class="plan-card">
        
        {{-- TAB 1: TEACHING --}}
        <div x-show="activeTab === 1" x-transition>
            <div class="section-head">
                <div class="section-icon"><i data-lucide="book-open"></i></div>
                <h3>Teaching Plan</h3>
            </div>

            <div class="row-group">
                <span class="row-label">A. Courses to be Taught</span>
                <template x-for="(item, idx) in planData.courses_to_teach" :key="idx">
                    <div class="data-row">
                        <button type="button" class="btn-remove" @click="removeRow('courses_to_teach', idx)">✕</button>
                        <div class="data-row-grid">
                            <div class="input-field">
                                <label>Code</label>
                                <input class="plan-input" x-model="item.code" placeholder="e.g. CS101">
                            </div>
                            <div class="input-field">
                                <label>Course Name</label>
                                <input class="plan-input" x-model="item.name" placeholder="e.g. Database Systems">
                            </div>
                            <div class="input-field">
                                <label>Semester / Level</label>
                                <input class="plan-input" x-model="item.semester" placeholder="e.g. Level 3 / Fall">
                            </div>
                        </div>
                    </div>
                </template>
                <button type="button" class="btn-add" @click="addRow('courses_to_teach')">
                    <i data-lucide="plus"></i> Add Course
                </button>
            </div>

            <div class="row-group">
                <span class="row-label">B. Courses to be Developed</span>
                <template x-for="(item, idx) in planData.courses_to_develop" :key="idx">
                    <div class="data-row">
                        <button type="button" class="btn-remove" @click="removeRow('courses_to_develop', idx)">✕</button>
                        <div class="data-row-grid">
                            <div class="input-field">
                                <label>Course</label>
                                <input class="plan-input" x-model="item.name" placeholder="Course title">
                            </div>
                            <div class="input-field" style="grid-column: span 2;">
                                <label>Areas of Development</label>
                                <input class="plan-input" x-model="item.development_areas" placeholder="e.g. New lab manual, updated curriculum">
                            </div>
                        </div>
                    </div>
                </template>
                <button type="button" class="btn-add" @click="addRow('courses_to_develop')">
                    <i data-lucide="plus"></i> Add Development Plan
                </button>
            </div>
        </div>

        {{-- TAB 2: RESEARCH --}}
        <div x-show="activeTab === 2" x-transition>
            <div class="section-head">
                <div class="section-icon"><i data-lucide="search"></i></div>
                <h3>Research & Contributions</h3>
            </div>

            <div class="row-group">
                <span class="row-label">A. Scientific Research (Planned)</span>
                <template x-for="(item, idx) in planData.planned_research" :key="idx">
                    <div class="data-row">
                        <button type="button" class="btn-remove" @click="removeRow('planned_research', idx)">✕</button>
                        <div class="data-row-grid">
                            <div class="input-field" style="grid-column: span 2;">
                                <label>Title</label>
                                <input class="plan-input" x-model="item.title" placeholder="Research paper title">
                            </div>
                            <div class="input-field">
                                <label>Expected Timeline</label>
                                <input class="plan-input" x-model="item.timeline" placeholder="e.g. Q4 2025">
                            </div>
                        </div>
                    </div>
                </template>
                <button type="button" class="btn-add" @click="addRow('planned_research')">
                    <i data-lucide="plus"></i> Add Research
                </button>
            </div>
        </div>

        {{-- TAB 3: SERVICE --}}
        <div x-show="activeTab === 3" x-transition>
            <div class="section-head">
                <div class="section-icon"><i data-lucide="users"></i></div>
                <h3>Service & Activities</h3>
            </div>

            <div class="row-group">
                <span class="row-label">University Service (Committees / Tasks)</span>
                <template x-for="(item, idx) in planData.university_activities" :key="idx">
                    <div class="data-row">
                        <button type="button" class="btn-remove" @click="removeRow('university_activities', idx)">✕</button>
                        <div class="data-row-grid">
                            <div class="input-field">
                                <label>Activity / Committee</label>
                                <input class="plan-input" x-model="item.activity">
                            </div>
                            <div class="input-field">
                                <label>Role</label>
                                <input class="plan-input" x-model="item.role">
                            </div>
                        </div>
                    </div>
                </template>
                <button type="button" class="btn-add" @click="addRow('university_activities')">
                    <i data-lucide="plus"></i> Add University Service
                </button>
            </div>
        </div>

        {{-- TAB 4: DEVELOPMENT --}}
        <div x-show="activeTab === 4" x-transition>
            <div class="section-head">
                <div class="section-icon"><i data-lucide="trending-up"></i></div>
                <h3>Capacity Development</h3>
            </div>

            <div class="row-group">
                <span class="row-label">Professional Development Areas</span>
                <template x-for="(item, idx) in planData.teaching_development" :key="idx">
                    <div class="data-row">
                        <button type="button" class="btn-remove" @click="removeRow('teaching_development', idx)">✕</button>
                        <div class="data-row-grid">
                            <div class="input-field">
                                <label>Area / Skill</label>
                                <input class="plan-input" x-model="item.area">
                            </div>
                            <div class="input-field">
                                <label>Method (Workshop/Course)</label>
                                <input class="plan-input" x-model="item.method">
                            </div>
                        </div>
                    </div>
                </template>
                <button type="button" class="btn-add" @click="addRow('teaching_development')">
                    <i data-lucide="plus"></i> Add Development Goal
                </button>
            </div>
        </div>

        {{-- Final Footer Actions --}}
        <div class="actions-footer">
            <div class="input-field" style="margin-right: auto; flex-direction: row; align-items: center; gap: 12px;">
                <label style="margin:0">Signature Name:</label>
                <input class="plan-input" style="width: 250px;" x-model="planData.signatory_name">
            </div>

            @if(in_array($plan->status, ['draft', 'rejected']))
                <form action="{{ route('doctor.annual-plans.submit', $plan) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-main btn-submit" onclick="return confirm('Ready to submit for review?')">
                        <i data-lucide="send"></i> Submit for Review
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    function annualPlanEditor() {
        return {
            activeTab: 1,
            saving: false,
            planData: {
                academic_year: @json($plan->academic_year),
                courses_to_teach: @json($plan->courses_to_teach ?? []),
                courses_to_develop: @json($plan->courses_to_develop ?? []),
                planned_research: @json($plan->planned_research ?? []),
                research_funding: @json($plan->research_funding ?? []),
                university_activities: @json($plan->university_activities ?? []),
                community_consultations: @json($plan->community_consultations ?? []),
                teaching_development: @json($plan->teaching_development ?? []),
                signatory_name: @json($plan->signatory_name ?? Auth::user()->name),
                signatory_date: @json($plan->signatory_date ? $plan->signatory_date->format('Y-m-d') : date('Y-m-d')),
            },
            init() {
                if (this.planData.courses_to_teach.length === 0) this.addRow('courses_to_teach');
                lucide.createIcons();
            },
            addRow(category) {
                const templates = {
                    courses_to_teach: { code: '', name: '', semester: '' },
                    courses_to_develop: { name: '', development_areas: '' },
                    planned_research: { title: '', timeline: '' },
                    research_funding: { project: '', source: '', amount: '' },
                    university_activities: { activity: '', role: '' },
                    community_consultations: { title: '', scope: '' },
                    teaching_development: { area: '', method: '' }
                };
                this.planData[category].push({...templates[category]});
                this.$nextTick(() => lucide.createIcons());
            },
            removeRow(category, index) {
                this.planData[category].splice(index, 1);
            },
            async saveDraft() {
                this.saving = true;
                try {
                    const response = await fetch("{{ route('doctor.annual-plans.update', $plan) }}", {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(this.planData)
                    });
                    if (response.ok) {
                        console.log('Saved');
                    }
                } catch (error) {
                    console.error('Error:', error);
                } finally {
                    this.saving = false;
                }
            }
        }
    }
</script>
@endpush
@endsection
