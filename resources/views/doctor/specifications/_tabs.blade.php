@php
    $basicInfo = $spec->basic_info ?? [];
    $defaultProgram = $course->department->academicPrograms->first();
    $programVal = $basicInfo['program'] ?? ($defaultProgram ? $defaultProgram->getTranslation('name', 'en') : '');
    $refTypes = [
        'textbook' => 'Textbook',
        'reference_book' => 'Reference book',
        'journal' => 'Journal / Periodical',
        'website' => 'Website',
        'report' => 'Report / Standard',
        'other' => 'Other',
    ];
@endphp

{{-- 1. Basic Information --}}
<div x-show="currentTab === 0" class="f13-tab-pane" x-cloak>
    <div class="f13-section">
        <h3 class="f13-section-title">1. Basic Information</h3>

        <div class="f13-grid-2">
            <div class="f13-field">
                <label>University</label>
                <input type="text" class="f13-input" value="{{ $course->department->faculty->university->getTranslation('name', 'en') ?? '' }}" disabled>
            </div>
            <div class="f13-field">
                <label>Faculty</label>
                <input type="text" class="f13-input" value="{{ $course->department->faculty->getTranslation('name', 'en') ?? '' }}" disabled>
            </div>
            <div class="f13-field">
                <label>Department</label>
                <input type="text" class="f13-input" value="{{ $course->department->getTranslation('name', 'en') ?? '' }}" disabled>
            </div>
            <div class="f13-field">
                <label>Program</label>
                <input type="text" name="basic_info[program]" class="f13-input" value="{{ old('basic_info.program', $programVal) }}" placeholder="Program name (as in official documents)">
            </div>
            <div class="f13-field">
                <label>Course title + Code</label>
                <input type="text" class="f13-input" value="{{ $course->code }} — {{ $course->getTranslation('name', 'en') }}" disabled>
            </div>
            <div class="f13-field">
                <label>Academic Year</label>
                <input type="text" name="academic_year" class="f13-input" value="{{ old('academic_year', $spec->academic_year) }}" placeholder="e.g. 2025/2026">
            </div>
            <div class="f13-field">
                <label>Date of approval</label>
                <input type="date" name="signatory_date" class="f13-input" value="{{ old('signatory_date', optional($spec->signatory_date)->format('Y-m-d')) }}">
            </div>
            <div class="f13-field">
                <label>Credit Hours</label>
                <input type="number" class="f13-input" value="{{ $course->credits }}" disabled>
            </div>
        </div>

        <h4 class="f13-subheading" style="margin-top: 1.75rem;">Lecture / Tutorial / Practical / Total (contact hours per week)</h4>
        <div class="f13-grid-3">
            <div class="f13-field">
                <label>Lecture</label>
                <input type="number" step="0.5" name="basic_info[lectures]" class="f13-input" value="{{ $basicInfo['lectures'] ?? '' }}">
            </div>
            <div class="f13-field">
                <label>Tutorial</label>
                <input type="number" step="0.5" name="basic_info[tutorials]" class="f13-input" value="{{ $basicInfo['tutorials'] ?? '' }}">
            </div>
            <div class="f13-field">
                <label>Practical</label>
                <input type="number" step="0.5" name="basic_info[practical]" class="f13-input" value="{{ $basicInfo['practical'] ?? '' }}">
            </div>
        </div>
        <div class="f13-field f13-field-narrow">
            <label>Total hours per week</label>
            <input type="number" step="0.5" name="basic_info[total_per_week]" class="f13-input" value="{{ $basicInfo['total_per_week'] ?? '' }}" placeholder="If specified separately">
        </div>

        <div class="f13-field">
            <label>Prerequisite(s)</label>
            <div class="f13-table-wrapper">
                <table class="f13-table">
                    <tbody>
                        <template x-for="(item, index) in prerequisites" :key="index">
                            <tr>
                                <td>
                                    <input type="text" :name="'prerequisites['+index+'][req]'" x-model="item.req" class="f13-input" placeholder="Course code or title">
                                </td>
                                <td style="width: 3.5rem; text-align: center;">
                                    <button type="button" @click="prerequisites.splice(index, 1)" class="f13-btn-delete" aria-label="Remove">
                                        <i data-lucide="trash-2" class="f13-icon"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <div class="f13-table-footer">
                    <button type="button" @click="addRow('prerequisites')" class="f13-btn-add f13-btn-sm">+ Add prerequisite</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. Course Objectives --}}
<div x-show="currentTab === 1" class="f13-tab-pane" x-cloak>
    <div class="f13-section">
        <div class="f13-toolbar">
            <h3 class="f13-section-title">2. Course Objectives</h3>
            <button type="button" class="f13-btn-import" @click="openImportModal('objectives')">Import from program</button>
        </div>
        <p class="f13-help-text">Number each objective (2.1, 2.2, …) as in the official template.</p>
        <div class="f13-field">
            <textarea name="course_objectives" class="f13-input" rows="14" placeholder="2.1 …&#10;2.2 …">{{ old('course_objectives', $spec->course_objectives) }}</textarea>
        </div>
    </div>
</div>

{{-- 3. ILOs --}}
<div x-show="currentTab === 2" class="f13-tab-pane" x-cloak>
    <div class="f13-section">
        <h3 class="f13-section-title">3. Intended Learning Outcomes (ILOs)</h3>
        <p class="f13-help-text" style="margin-bottom: 1.25rem;">Define codes (e.g. A-1, a1-1, b12-1). These codes are the only options available later for assessment mapping and the skills matrix.</p>

        @php
            $ilosCategories = [
                'ilos_knowledge' => ['title' => 'A. Knowledge and Understanding', 'placeholder' => 'e.g. A-1, a1-1'],
                'ilos_intellectual' => ['title' => 'B. Intellectual Skills', 'placeholder' => 'e.g. B-2, b12-1'],
                'ilos_professional' => ['title' => 'C. Professional and Practical Skills', 'placeholder' => 'e.g. C-1, c3-2'],
                'ilos_general' => ['title' => 'D. General and Transferable Skills', 'placeholder' => 'e.g. D-1, d6-1'],
            ];
        @endphp

        @foreach ($ilosCategories as $key => $cat)
            <div class="f13-table-wrapper" style="margin-bottom: 1.5rem;">
                <div class="f13-table-header">
                    <h4 class="f13-table-title">{{ $cat['title'] }}</h4>
                    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                        <button type="button" @click="openImportModal('{{ $key }}')" class="f13-btn-import">Import</button>
                        <button type="button" @click="addRow('{{ $key }}')" class="f13-btn-add">+ Add ILO</button>
                    </div>
                </div>
                <table class="f13-table">
                    <thead>
                        <tr>
                            <th style="width: 9rem;">Code</th>
                            <th>Outcome</th>
                            <th style="width: 3.5rem;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in {{ $key }}" :key="index">
                            <tr>
                                <td>
                                    <input type="text" :name="'{{ $key }}['+index+'][code]'" x-model="item.code" class="f13-input" placeholder="{{ $cat['placeholder'] }}">
                                </td>
                                <td>
                                    <input type="text" :name="'{{ $key }}['+index+'][desc]'" x-model="item.desc" class="f13-input" placeholder="Description">
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" @click="{{ $key }}.splice(index, 1)" class="f13-btn-delete" aria-label="Remove">
                                        <i data-lucide="trash-2" class="f13-icon"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>
</div>

{{-- 4. Contents --}}
<div x-show="currentTab === 3" class="f13-tab-pane" x-cloak>
    <div class="f13-section">
        <h3 class="f13-section-title">4. Contents</h3>
        <div class="f13-table-wrapper">
            <div class="f13-table-header">
                <h4 class="f13-table-title">Course contents</h4>
                <button type="button" @click="addRow('course_content')" class="f13-btn-add">+ Add row</button>
            </div>
            <table class="f13-table">
                <thead>
                    <tr>
                        <th style="width: 3rem;">No.</th>
                        <th>Topic</th>
                        <th style="width: 6.5rem;">Contact hrs</th>
                        <th style="width: 6rem;">Lectures</th>
                        <th style="width: 7.5rem;">Practical / Tutorials</th>
                        <th style="width: 3.5rem;"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(item, index) in course_content" :key="index">
                        <tr>
                            <td style="text-align: center; color: var(--cx-text-muted); font-weight: 600;" x-text="index + 1"></td>
                            <td>
                                <input type="text" :name="'course_content['+index+'][topic]'" x-model="item.topic" class="f13-input" placeholder="Topic">
                            </td>
                            <td>
                                <input type="number" step="0.5" :name="'course_content['+index+'][contact_hours]'" x-model="item.contact_hours" class="f13-input">
                            </td>
                            <td>
                                <input type="number" step="0.5" :name="'course_content['+index+'][lectures]'" x-model="item.lectures" class="f13-input">
                            </td>
                            <td>
                                <input type="number" step="0.5" :name="'course_content['+index+'][practical]'" x-model="item.practical" class="f13-input">
                            </td>
                            <td style="text-align: center;">
                                <button type="button" @click="course_content.splice(index, 1)" class="f13-btn-delete" aria-label="Remove">
                                    <i data-lucide="trash-2" class="f13-icon"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- 5. Teaching and Learning Methods --}}
<div x-show="currentTab === 4" class="f13-tab-pane" x-cloak>
    <div class="f13-section">
        <h3 class="f13-section-title">5. Teaching and Learning Methods</h3>
        <div class="f13-table-wrapper">
            <div class="f13-table-header">
                <h4 class="f13-table-title">Methods</h4>
                <button type="button" @click="addRow('teaching_methods')" class="f13-btn-add">+ Add</button>
            </div>
            <table class="f13-table">
                <thead>
                    <tr>
                        <th>Method</th>
                        <th style="width: 3.5rem;"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(item, index) in teaching_methods" :key="index">
                        <tr>
                            <td>
                                <input type="text" :name="'teaching_methods['+index+'][method]'" x-model="item.method" class="f13-input" placeholder="e.g. Lectures, case studies, …">
                            </td>
                            <td style="text-align: center;">
                                <button type="button" @click="teaching_methods.splice(index, 1)" class="f13-btn-delete" aria-label="Remove">
                                    <i data-lucide="trash-2" class="f13-icon"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- 6. Assessment --}}
<div x-show="currentTab === 5" class="f13-tab-pane" x-cloak>
    <div class="f13-section">
        <h3 class="f13-section-title">6. Student Assessment Methods</h3>

        <div style="margin-bottom: 1.75rem;">
            <h4 class="f13-subheading" style="margin-top: 0;">a. Assessment methods (map to ILOs)</h4>
            <p class="f13-help-text">اختر أكواد ILO بالنقر على المربعات — <span class="f13-legend-a">A</span> معرفة، <span class="f13-legend-b">B</span> فكرية، <span class="f13-legend-c">C</span> مهنية، <span class="f13-legend-d">D</span> عامة. (من التبويب 3 فقط)</p>
            <div class="f13-table-wrapper">
                <table class="f13-table">
                    <thead>
                        <tr>
                            <th style="width: 28%;">Assessment method</th>
                            <th>ILOs addressed</th>
                            <th style="width: 3.5rem;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in assessment_methods" :key="index">
                            <tr>
                                <td style="vertical-align: top;">
                                    <input type="text" :name="'assessment_methods['+index+'][method]'" x-model="item.method" class="f13-input" placeholder="e.g. Midterm exam">
                                </td>
                                <td style="vertical-align: top;">
                                    <template x-for="code in item.ilos" :key="'am-h-'+index+'-'+code">
                                        <input type="hidden" :name="'assessment_methods['+index+'][ilos][]'" :value="code">
                                    </template>
                                    <div class="ilo-chip-group">
                                        <template x-for="ilo in allIlos" :key="'am-'+ilo.code+'-'+index">
                                            <button type="button"
                                                :class="[
                                                    'ilo-chip',
                                                    'ilo-chip--' + String(ilo._cat || 'A').toLowerCase(),
                                                    item.ilos.includes(ilo.code) ? 'ilo-chip--selected' : ''
                                                ]"
                                                @click.prevent="toggleIloSelection(item.ilos, ilo.code)"
                                                :title="ilo.desc || ilo.code"
                                                x-text="ilo.code"></button>
                                        </template>
                                        <span class="ilo-chip-hint" x-show="allIlos.length === 0">أضف ILOs في التبويب 3 أولاً.</span>
                                    </div>
                                </td>
                                <td style="text-align: center; vertical-align: top;">
                                    <button type="button" @click="assessment_methods.splice(index, 1)" class="f13-btn-delete" aria-label="Remove row">
                                        <i data-lucide="trash-2" class="f13-icon"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <div class="f13-table-footer">
                    <button type="button" @click="addRow('assessment_methods')" class="f13-btn-add f13-btn-sm">+ Add row</button>
                </div>
            </div>
        </div>

        <div class="f13-grid-2">
            <div>
                <h4 class="f13-subheading" style="margin-top: 0;">b. Assessment schedule</h4>
                <div class="f13-table-wrapper">
                    <table class="f13-table">
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>Timing / Week</th>
                                <th style="width: 3rem;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in assessment_schedule" :key="index">
                                <tr>
                                    <td><input type="text" :name="'assessment_schedule['+index+'][method]'" x-model="item.method" class="f13-input"></td>
                                    <td><input type="text" :name="'assessment_schedule['+index+'][week]'" x-model="item.week" class="f13-input"></td>
                                    <td><button type="button" @click="assessment_schedule.splice(index, 1)" class="f13-btn-delete" aria-label="Remove"><i data-lucide="x" class="f13-icon"></i></button></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <div class="f13-table-footer">
                        <button type="button" @click="addRow('assessment_schedule')" class="f13-btn-add f13-btn-sm">+ Add</button>
                    </div>
                </div>
            </div>
            <div>
                <h4 class="f13-subheading" style="margin-top: 0;">c. Weighting of assessments</h4>
                <div class="f13-table-wrapper">
                    <table class="f13-table">
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th style="width: 6rem;">Weight %</th>
                                <th style="width: 3rem;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in assessment_weighting" :key="index">
                                <tr>
                                    <td><input type="text" :name="'assessment_weighting['+index+'][method]'" x-model="item.method" class="f13-input"></td>
                                    <td><input type="number" step="0.5" :name="'assessment_weighting['+index+'][weight]'" x-model="item.weight" class="f13-input"></td>
                                    <td><button type="button" @click="assessment_weighting.splice(index, 1)" class="f13-btn-delete" aria-label="Remove"><i data-lucide="x" class="f13-icon"></i></button></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <div class="f13-table-footer">
                        <button type="button" @click="addRow('assessment_weighting')" class="f13-btn-add f13-btn-sm">+ Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 7. References --}}
<div x-show="currentTab === 6" class="f13-tab-pane" x-cloak>
    <div class="f13-section">
        <h3 class="f13-section-title">7. List of References</h3>
        <div class="f13-table-wrapper" style="margin-bottom: 1.25rem;">
            <div class="f13-table-header">
                <h4 class="f13-table-title">References (with type)</h4>
                <button type="button" @click="addRow('reference_items')" class="f13-btn-add">+ Add reference</button>
            </div>
            <table class="f13-table">
                <thead>
                    <tr>
                        <th>Citation / Title</th>
                        <th style="width: 12.5rem;">Type</th>
                        <th style="width: 3.5rem;"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(item, index) in reference_items" :key="index">
                        <tr>
                            <td>
                                <input type="text" :name="'reference_items['+index+'][citation]'" x-model="item.citation" class="f13-input" placeholder="Author, title, publisher, year…">
                            </td>
                            <td>
                                <select class="f13-input" :name="'reference_items['+index+'][ref_type]'" x-model="item.ref_type">
                                    @foreach ($refTypes as $val => $label)
                                        <option value="{{ $val }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td style="text-align: center;">
                                <button type="button" @click="reference_items.splice(index, 1)" class="f13-btn-delete" aria-label="Remove">
                                    <i data-lucide="trash-2" class="f13-icon"></i>
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <div class="f13-field">
            <label>Additional notes (optional)</label>
            <textarea name="references" class="f13-input" rows="4" placeholder="Further bibliographic notes…">{{ old('references', $spec->references) }}</textarea>
        </div>
    </div>
</div>

{{-- 8. Matrix --}}
<div x-show="currentTab === 7" class="f13-tab-pane" x-cloak>
    <div class="f13-section">
        <h3 class="f13-section-title">8. Matrix of Learning and Skills</h3>
        <p style="font-size: 13px; color: #64748b; margin-bottom: 16px;">اربط المحتوى بأسبوع الدراسة ثم انقر المربعات الصغيرة لكل عمود — كل عمود يعرض ILOs من نفس الفئة في التبويب 3 فقط.</p>

        <div class="f13-table-wrapper">
            <div class="f13-table-header">
                <h4 class="f13-table-title">Matrix</h4>
                <button type="button" @click="addRow('skills_matrix')" class="f13-btn-add">+ Add row</button>
            </div>
            <div class="f13-matrix-scroll">
                <table class="f13-table f13-matrix-table">
                    <thead>
                        <tr>
                            <th style="min-width: 11rem;">Course content / Topic</th>
                            <th style="width: 4.5rem;">Study week</th>
                            <th class="f13-th-a" style="min-width: 9.25rem;">Knowledge (A)</th>
                            <th class="f13-th-b" style="min-width: 9.25rem;">Intellectual (B)</th>
                            <th class="f13-th-c" style="min-width: 9.25rem;">Professional (C)</th>
                            <th class="f13-th-d" style="min-width: 9.25rem;">General (D)</th>
                            <th style="width: 3rem;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in skills_matrix" :key="index">
                            <tr>
                                <td style="vertical-align: top;">
                                    <input type="text" :name="'skills_matrix['+index+'][content]'" x-model="item.content" class="f13-input">
                                </td>
                                <td style="vertical-align: top;">
                                    <input type="text" :name="'skills_matrix['+index+'][week]'" x-model="item.week" class="f13-input">
                                </td>
                                <td class="f13-matrix-col-a" style="vertical-align: top;">
                                    <template x-for="code in item.knowledge" :key="'mk-'+index+code">
                                        <input type="hidden" :name="'skills_matrix['+index+'][knowledge][]'" :value="code">
                                    </template>
                                    <div class="ilo-chip-group ilo-chip-group--compact">
                                        <template x-for="ilo in ilos_knowledge.filter(i => (i.code||'').trim())" :key="'k-'+ilo.code+index">
                                            <button type="button" class="ilo-chip ilo-chip--a"
                                                :class="item.knowledge.includes(ilo.code) ? 'ilo-chip--selected' : ''"
                                                @click.prevent="toggleIloSelection(item.knowledge, ilo.code)"
                                                :title="ilo.desc || ilo.code"
                                                x-text="ilo.code"></button>
                                        </template>
                                        <span class="ilo-chip-hint" x-show="ilos_knowledge.filter(i => (i.code||'').trim()).length === 0">—</span>
                                    </div>
                                </td>
                                <td class="f13-matrix-col-b" style="vertical-align: top;">
                                    <template x-for="code in item.intellectual" :key="'mi-'+index+code">
                                        <input type="hidden" :name="'skills_matrix['+index+'][intellectual][]'" :value="code">
                                    </template>
                                    <div class="ilo-chip-group ilo-chip-group--compact">
                                        <template x-for="ilo in ilos_intellectual.filter(i => (i.code||'').trim())" :key="'i-'+ilo.code+index">
                                            <button type="button" class="ilo-chip ilo-chip--b"
                                                :class="item.intellectual.includes(ilo.code) ? 'ilo-chip--selected' : ''"
                                                @click.prevent="toggleIloSelection(item.intellectual, ilo.code)"
                                                :title="ilo.desc || ilo.code"
                                                x-text="ilo.code"></button>
                                        </template>
                                        <span class="ilo-chip-hint" x-show="ilos_intellectual.filter(i => (i.code||'').trim()).length === 0">—</span>
                                    </div>
                                </td>
                                <td class="f13-matrix-col-c" style="vertical-align: top;">
                                    <template x-for="code in item.professional" :key="'mp-'+index+code">
                                        <input type="hidden" :name="'skills_matrix['+index+'][professional][]'" :value="code">
                                    </template>
                                    <div class="ilo-chip-group ilo-chip-group--compact">
                                        <template x-for="ilo in ilos_professional.filter(i => (i.code||'').trim())" :key="'p-'+ilo.code+index">
                                            <button type="button" class="ilo-chip ilo-chip--c"
                                                :class="item.professional.includes(ilo.code) ? 'ilo-chip--selected' : ''"
                                                @click.prevent="toggleIloSelection(item.professional, ilo.code)"
                                                :title="ilo.desc || ilo.code"
                                                x-text="ilo.code"></button>
                                        </template>
                                        <span class="ilo-chip-hint" x-show="ilos_professional.filter(i => (i.code||'').trim()).length === 0">—</span>
                                    </div>
                                </td>
                                <td class="f13-matrix-col-d" style="vertical-align: top;">
                                    <template x-for="code in item.general" :key="'mg-'+index+code">
                                        <input type="hidden" :name="'skills_matrix['+index+'][general][]'" :value="code">
                                    </template>
                                    <div class="ilo-chip-group ilo-chip-group--compact">
                                        <template x-for="ilo in ilos_general.filter(i => (i.code||'').trim())" :key="'g-'+ilo.code+index">
                                            <button type="button" class="ilo-chip ilo-chip--d"
                                                :class="item.general.includes(ilo.code) ? 'ilo-chip--selected' : ''"
                                                @click.prevent="toggleIloSelection(item.general, ilo.code)"
                                                :title="ilo.desc || ilo.code"
                                                x-text="ilo.code"></button>
                                        </template>
                                        <span class="ilo-chip-hint" x-show="ilos_general.filter(i => (i.code||'').trim()).length === 0">—</span>
                                    </div>
                                </td>
                                <td style="text-align: center; vertical-align: top;">
                                    <button type="button" @click="skills_matrix.splice(index, 1)" class="f13-btn-delete" aria-label="Remove row">
                                        <i data-lucide="trash-2" class="f13-icon"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="f13-signoff f13-grid-2">
            <div class="f13-field">
                <label>Course Coordinator</label>
                <input type="text" name="signatory_name" class="f13-input" value="{{ old('signatory_name', $spec->signatory_name ?? Auth::user()->name) }}">
            </div>
            <div class="f13-field">
                <label>Head of Department</label>
                <input type="text" class="f13-input" value="{{ $course->department->head->name ?? '—' }}" disabled>
            </div>
        </div>
    </div>
</div>
