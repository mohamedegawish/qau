@extends('layouts.doctor')

@section('page_title', 'Course Report: ' . $course->getTranslation('name','en'))

@push('head')
@include('doctor.specifications._styles')
<style>
    .f16-stat-card {
        background: #F9FAFB;
        border: 1px solid #E5E7EB;
        padding: 16px;
        border-radius: 12px;
    }
    .f16-stat-card label {
        display: block;
        font-size: 13px;
        color: #6B7280;
        margin-bottom: 8px;
    }
    .f16-stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
</style>
@endpush

@section('doctor_content')
<div class="f13-wrapper" x-data="courseReportWizard()">
    
    {{-- Header --}}
    <div class="f13-header">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 24px; color: #111827;">Academic Course Report (Form 16)</h2>
            <div style="font-size: 14px; color: #6B7280; display: flex; gap: 16px;">
                <span><i data-lucide="book-open" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i> {{ $course->code }} - {{ $course->getTranslation('name','en') }}</span>
                <span><i data-lucide="building" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i> {{ $course->department->getTranslation('name','en') }}</span>
            </div>
        </div>
        
        <div style="display: flex; gap: 12px; align-items: center;">
            <div class="f13-status {{ $report->status }}">
                {{ $report->status_label }}
            </div>
            @if(in_array($report->status, ['draft', 'rejected']))
                <button type="button" @click="$refs.mainForm.submit()" class="f13-btn-primary">
                    <i data-lucide="save" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i> Save as Draft
                </button>
                <form action="{{ route('doctor.reports.submit', $course) }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="f13-btn-success" onclick="return confirm('Are you sure you want to submit the report for review?')">
                        <i data-lucide="send" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i> Submit for Review
                    </button>
                </form>
            @endif
            <a href="{{ route('doctor.reports.preview', $course) }}" target="_blank" class="f13-btn-secondary">
                <i data-lucide="printer" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i> Preview & Print
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="f13-alert success">{{ session('success') }}</div>
    @endif
    @if($report->rejection_reason)
        <div class="f13-alert error">
            <strong>Rejection Reason:</strong><br>
            {{ $report->rejection_reason }}
        </div>
    @endif

    {{-- Tabs Navigation --}}
    <div class="f13-tabs">
        <template x-for="(tab, index) in tabs" :key="index">
            <button class="f13-tab-btn" 
                    :class="{'active': currentTab === index}"
                    @click="currentTab = index">
                <span x-html="tab.icon"></span>
                <span x-text="tab.title"></span>
            </button>
        </template>
    </div>

    {{-- Form Area --}}
    <form x-ref="mainForm" action="{{ route('doctor.reports.update', $course) }}" method="POST" class="f13-form">
        @csrf
        
        {{-- Tab 0: Basic Information --}}
        <div x-show="currentTab === 0" class="f13-tab-pane">
            <div class="f13-section">
                <h3 class="f13-section-title">A - Basic Information</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div class="f13-field">
                        <label>Course Name and Code</label>
                        <input type="text" class="f13-input" value="{{ $course->code }} - {{ $course->getTranslation('name','en') }}" disabled>
                    </div>
                    <div class="f13-field">
                        <label>Specialization</label>
                        <input type="text" name="basic_info[specialization]" x-model="basic_info.specialization" class="f13-input">
                    </div>
                    <div class="f13-field">
                        <label>Level / Grade</label>
                        <input type="text" name="basic_info[level]" x-model="basic_info.level" class="f13-input" placeholder="Example: Level 3">
                    </div>
                    <div class="f13-field">
                        <label>Academic Year</label>
                        <input type="text" name="academic_year" class="f13-input" value="{{ $report->academic_year }}">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div class="f13-field">
                        <label>System for selecting exam committee</label>
                        <input type="text" name="basic_info[committee]" x-model="basic_info.committee" class="f13-input" placeholder="Enter the system used...">
                    </div>
                    <div class="f13-field">
                        <label>External examiner system</label>
                        <select name="basic_info[external_examiner]" x-model="basic_info.external_examiner" class="f13-input">
                            <option value="available">Available</option>
                            <option value="not_available">Not Available</option>
                        </select>
                    </div>
                    <div class="f13-field">
                        <label>Number of Lecturers</label>
                        <input type="number" name="basic_info[lecturers_count]" x-model="basic_info.lecturers_count" class="f13-input">
                    </div>
                </div>
            </div>
        </div>

        {{-- Tab 1: Statistics --}}
        <div x-show="currentTab === 1" class="f13-tab-pane" style="display: none;">
            <div class="f13-section">
                <h3 class="f13-section-title">B - Specialized Information: 1. Statistics</h3>
                
                <div class="f16-stat-grid">
                    <div class="f16-stat-card">
                        <label>Number of Enrolled Students</label>
                        <input type="number" name="student_statistics[enrolled]" x-model="student_statistics.enrolled" class="f13-input">
                    </div>
                    <div class="f16-stat-card">
                        <label>Number of Students Attended</label>
                        <input type="number" name="student_statistics[attended]" x-model="student_statistics.attended" class="f13-input">
                    </div>
                    <div class="f16-stat-card">
                        <label>Number of Passed Students</label>
                        <input type="number" name="student_statistics[passed]" x-model="student_statistics.passed" class="f13-input">
                    </div>
                    <div class="f16-stat-card">
                        <label>Number of Failed Students</label>
                        <input type="number" name="student_statistics[failed]" x-model="student_statistics.failed" class="f13-input">
                    </div>
                </div>

                <h4 style="font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 16px;">Success Percentage by Grade:</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 16px; background: #F3F4F6; padding: 20px; border-radius: 12px;">
                    <div class="f13-field" style="margin:0;">
                        <label>Excellent (%)</label>
                        <input type="number" step="0.1" name="student_statistics[grades][excellent]" x-model="student_statistics.grades.excellent" class="f13-input">
                    </div>
                    <div class="f13-field" style="margin:0;">
                        <label>Very Good (%)</label>
                        <input type="number" step="0.1" name="student_statistics[grades][very_good]" x-model="student_statistics.grades.very_good" class="f13-input">
                    </div>
                    <div class="f13-field" style="margin:0;">
                        <label>Good (%)</label>
                        <input type="number" step="0.1" name="student_statistics[grades][good]" x-model="student_statistics.grades.good" class="f13-input">
                    </div>
                    <div class="f13-field" style="margin:0;">
                        <label>Pass (%)</label>
                        <input type="number" step="0.1" name="student_statistics[grades][pass]" x-model="student_statistics.grades.pass" class="f13-input">
                    </div>
                </div>
            </div>
        </div>

        {{-- Tab 2: Course Teaching --}}
        <div x-show="currentTab === 2" class="f13-tab-pane" style="display: none;">
            <div class="f13-section">
                <h3 class="f13-section-title">2. Course Teaching</h3>
                
                <div class="f13-table-wrapper" style="margin-bottom: 24px;">
                    <div class="f13-table-header">
                        <h4 class="f13-table-title">Topics Taught</h4>
                        <button type="button" @click="addRow('topics')" class="f13-btn-add">+ Add Topic</button>
                    </div>
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB;">
                                <th style="padding: 12px; text-align:left;">Topic</th>
                                <th style="padding: 12px; text-align:center; width: 120px;">Taught?</th>
                                <th style="padding: 12px; width: 60px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in teaching_info.topics" :key="index">
                                <tr style="border-bottom: 1px solid #F3F4F6;">
                                    <td style="padding: 12px;">
                                        <input type="text" :name="'teaching_info[topics]['+index+'][topic]'" x-model="item.topic" class="f13-input" placeholder="Topic name...">
                                    </td>
                                    <td style="padding: 12px; text-align: center;">
                                        <input type="checkbox" :name="'teaching_info[topics]['+index+'][taught]'" x-model="item.taught" style="width: 20px; height: 20px;">
                                    </td>
                                    <td style="padding: 12px; text-align: center;">
                                        <button type="button" @click="removeRow('topics', index)" style="background:none; border:none; color:#EF4444; cursor:pointer;"><i data-lucide="trash-2" style="width:18px;height:18px;"></i></button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div class="f13-field">
                        <label>Percentage of content taught %</label>
                        <input type="number" name="teaching_info[completion]" x-model="teaching_info.completion" class="f13-input">
                    </div>
                    <div class="f13-field">
                        <label>Lecturers' commitment level</label>
                        <select name="teaching_info[commitment]" x-model="teaching_info.commitment" class="f13-input">
                            <option value="high">Very High</option>
                            <option value="medium">Medium</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    <div class="f13-field">
                        <label>Exam coverage of topics</label>
                        <select name="teaching_info[coverage]" x-model="teaching_info.coverage" class="f13-input">
                            <option value="full">Full Coverage</option>
                            <option value="partial">Partial Coverage</option>
                            <option value="poor">Poor Coverage</option>
                        </select>
                    </div>
                </div>

                <div class="f13-field" style="margin-bottom: 20px;">
                    <label>Teaching and Learning Methods Used</label>
                    <textarea name="teaching_info[methods]" x-model="teaching_info.methods" class="f13-input" rows="2" placeholder="Lectures, Brainstorming, Working Groups..."></textarea>
                </div>
                <div class="f13-field">
                    <label>Student Assessment Method</label>
                    <textarea name="teaching_info[assessment]" x-model="teaching_info.assessment" class="f13-input" rows="2" placeholder="Written Exam, Year Work, Practical Exam..."></textarea>
                </div>
            </div>
        </div>

        {{-- Tab 3: Resources & Constraints --}}
        <div x-show="currentTab === 3" class="f13-tab-pane" style="display: none;">
            <div class="f13-section">
                <h3 class="f13-section-title">3. Available Teaching Resources</h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div class="f13-field">
                        <label>Scientific References</label>
                        <select name="resources_info[references]" x-model="resources_info.references" class="f13-input">
                            <option value="available">Available</option>
                            <option value="limited">Limited Availability</option>
                            <option value="unavailable">Not Available</option>
                        </select>
                    </div>
                    <div class="f13-field">
                        <label>Teaching Aids</label>
                        <select name="resources_info[aid]" x-model="resources_info.aid" class="f13-input">
                            <option value="available">Available</option>
                            <option value="limited">Limited Availability</option>
                            <option value="unavailable">Not Available</option>
                        </select>
                    </div>
                    <div class="f13-field">
                        <label>Supplies and Materials</label>
                        <select name="resources_info[materials]" x-model="resources_info.materials" class="f13-input">
                            <option value="available">Available</option>
                            <option value="limited">Limited Availability</option>
                            <option value="unavailable">Not Available</option>
                        </select>
                    </div>
                </div>

                <div class="f13-field" style="margin-bottom: 20px;">
                    <h3 class="f13-section-title">4. Administrative and Organizational Constraints</h3>
                    <textarea name="admin_constraints" class="f13-input" rows="3" placeholder="Enter any administrative or organizational constraints faced...">{{ $report->admin_constraints }}</textarea>
                </div>

                <div class="f13-field" style="margin-bottom: 20px;">
                    <h3 class="f13-section-title">5. Student Evaluation Results</h3>
                    <textarea name="student_evaluation_results" class="f13-input" rows="3" placeholder="Summary of student evaluation results...">{{ $report->student_evaluation_results }}</textarea>
                </div>
            </div>
        </div>

        {{-- Tab 4: Development & Improvement --}}
        <div x-show="currentTab === 4" class="f13-tab-pane" style="display: none;">
            <div class="f13-section">
                <h3 class="f13-section-title">6. Course Improvement Proposals</h3>
                <textarea name="improvement_proposals" class="f13-input" rows="3" placeholder="Enter your proposals for course improvement...">{{ $report->improvement_proposals }}</textarea>
                
                <h3 class="f13-section-title" style="margin-top: 24px;">7. External Reviewer Comments</h3>
                <textarea name="external_reviewer_comments" class="f13-input" rows="3" placeholder="Enter external reviewer comments if any...">{{ $report->external_reviewer_comments }}</textarea>

                <h3 class="f13-section-title" style="margin-top: 24px;">8 & 9. Previous Development Proposals</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="f13-field">
                        <label>Proposals implemented from previous year</label>
                        <textarea name="development_implementation[implemented]" x-model="development_implementation.implemented" class="f13-input" rows="3"></textarea>
                    </div>
                    <div class="f13-field">
                        <label>Proposals not implemented (and reasons)</label>
                        <textarea name="development_implementation[not_implemented]" x-model="development_implementation.not_implemented" class="f13-input" rows="3"></textarea>
                    </div>
                </div>

                <h3 class="f13-section-title" style="margin-top: 24px;">10. Course Development Plan for Next Year</h3>
                <div class="f13-table-wrapper">
                    <div class="f13-table-header">
                        <h4 class="f13-table-title">Development Plan Table</h4>
                        <button type="button" @click="addRow('action_plan')" class="f13-btn-add">+ Add Item</button>
                    </div>
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB;">
                                <th style="padding: 12px; text-align:left;">Development Area</th>
                                <th style="padding: 12px; text-align:left;">Development Description</th>
                                <th style="padding: 12px; text-align:left; width: 15%;">Timing</th>
                                <th style="padding: 12px; text-align:left; width: 15%;">Responsible</th>
                                <th style="padding: 12px; width: 60px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in action_plan" :key="index">
                                <tr style="border-bottom: 1px solid #F3F4F6;">
                                    <td style="padding: 12px;"><input type="text" :name="'action_plan['+index+'][area]'" x-model="item.area" class="f13-input"></td>
                                    <td style="padding: 12px;"><input type="text" :name="'action_plan['+index+'][action]'" x-model="item.action" class="f13-input"></td>
                                    <td style="padding: 12px;"><input type="text" :name="'action_plan['+index+'][timing]'" x-model="item.timing" class="f13-input"></td>
                                    <td style="padding: 12px;"><input type="text" :name="'action_plan['+index+'][responsible]'" x-model="item.responsible" class="f13-input"></td>
                                    <td style="padding: 12px; text-align: center;">
                                        <button type="button" @click="removeRow('action_plan', index)" style="background:none; border:none; color:#EF4444; cursor:pointer;"><i data-lucide="trash-2" style="width:18px;height:18px;"></i></button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 32px; padding: 24px; background: #F9FAFB; border-radius: 12px; border: 1px solid #E5E7EB;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="f13-field" style="margin:0;">
                            <label>Course Coordinator Name</label>
                            <input type="text" name="signatory_name" class="f13-input" value="{{ $report->signatory_name ?? auth()->user()->name }}">
                        </div>
                        <div class="f13-field" style="margin:0;">
                            <label>Date</label>
                            <input type="date" name="signatory_date" class="f13-input" value="{{ $report->signatory_date?->format('Y-m-d') ?? date('Y-m-d') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
</div>

@push('scripts')
<script>
    function courseReportWizard() {
        return {
            currentTab: 0,
            tabs: [
                { icon: '<i data-lucide="info" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>', title: 'A - Basic Info' },
                { icon: '<i data-lucide="bar-chart-2" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>', title: 'B1 - Statistics' },
                { icon: '<i data-lucide="book-open" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>', title: 'B2 - Teaching' },
                { icon: '<i data-lucide="tool" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>', title: 'B3-5 - Resources' },
                { icon: '<i data-lucide="trending-up" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-left:4px;"></i>', title: 'B6-10 - Development' }
            ],
            
            // Data bindings
            basic_info: @json($report->basic_info ?: []),
            student_statistics: @json($report->student_statistics ?: []),
            teaching_info: @json($report->teaching_info ?: []),
            resources_info: @json($report->resources_info ?: []),
            development_implementation: @json($report->development_implementation ?: []),
            action_plan: @json($report->action_plan ?: []),

            addRow(type) {
                if (type === 'topics') {
                    this.teaching_info.topics.push({ topic: '', taught: true });
                } else if (type === 'action_plan') {
                    this.action_plan.push({ area: '', action: '', timing: '', responsible: '' });
                }
                this.$nextTick(() => lucide.createIcons());
            },

            removeRow(type, index) {
                if (type === 'topics') {
                    if (this.teaching_info.topics.length > 1) this.teaching_info.topics.splice(index, 1);
                } else if (type === 'action_plan') {
                    if (this.action_plan.length > 1) this.action_plan.splice(index, 1);
                }
            }
        }
    }
</script>
@endpush
@endsection
