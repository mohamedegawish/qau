@extends('layouts.department-head')

@section('page_title', 'Course Report: ' . $course->getTranslation('name','en'))

@push('head')
@include('doctor.specifications._styles')
<style>
    .f16-stat-card { background: #F9FAFB; border: 1px solid #E5E7EB; padding: 16px; border-radius: 12px; }
    .f16-stat-card label { display: block; font-size: 13px; color: #6B7280; margin-bottom: 8px; }
    .f16-stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
</style>
@endpush

@section('dh_content')
<div class="f13-wrapper" x-data="courseReportWizard()">
    
    {{-- Header --}}
    <div class="f13-header">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 24px; color: #111827;">Academic Course Report (Form 16)</h2>
            <div style="font-size: 14px; color: #6B7280; display: flex; gap: 16px;">
                <span><i data-lucide="book-open" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> {{ $course->code }} - {{ $course->getTranslation('name','en') }}</span>
                <span><i data-lucide="building" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> {{ $course->department->getTranslation('name','en') }}</span>
            </div>
        </div>
        
        <div style="display: flex; gap: 12px; align-items: center;">
            <div class="f13-status {{ $report->status }}">
                {{ ucfirst(str_replace('_', ' ', $report->status)) }}
            </div>
            @if(in_array($report->status, ['draft', 'rejected']))
                <button type="button" @click="$refs.mainForm.submit()" class="f13-btn-primary">
                    <i data-lucide="save" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Save as Draft
                </button>
            @endif
            <a href="{{ route('admin.reports.pdf.course-report', $report->id) }}" target="_blank" class="f13-btn-secondary">
                <i data-lucide="printer" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i> Preview & Print
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="f13-alert success">{{ session('success') }}</div>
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
    <form x-ref="mainForm" action="{{ route('dh.my-courses.report.update', $course) }}" method="POST" class="f13-form">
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
                        <input type="text" name="basic_info[level]" x-model="basic_info.level" class="f13-input">
                    </div>
                    <div class="f13-field">
                        <label>Academic Year</label>
                        <input type="text" name="academic_year" class="f13-input" value="{{ $report->academic_year }}">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div class="f13-field">
                        <label>System for selecting exam committee</label>
                        <input type="text" name="basic_info[committee]" x-model="basic_info.committee" class="f13-input">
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
                                    <td style="padding: 12px;"><input type="text" :name="'teaching_info[topics]['+index+'][topic]'" x-model="item.topic" class="f13-input" placeholder="Topic name..."></td>
                                    <td style="padding: 12px; text-align: center;"><input type="checkbox" :name="'teaching_info[topics]['+index+'][taught]'" x-model="item.taught" style="width: 20px; height: 20px;"></td>
                                    <td style="padding: 12px; text-align: center;">
                                        <button type="button" @click="removeRow('topics', index)" style="background:none; border:none; color:#EF4444; cursor:pointer;"><i data-lucide="trash-2" style="width:18px;height:18px;"></i></button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div x-show="currentTab === 3" class="f13-tab-pane" style="display: none;">
             <div class="f13-section">
                <h3 class="f13-section-title">3-5. Resources and Constraints</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div class="f13-field">
                        <label>Scientific References</label>
                        <select name="resources_info[references]" x-model="resources_info.references" class="f13-input">
                            <option value="available">Available</option>
                            <option value="limited">Limited Availability</option>
                            <option value="unavailable">Not Available</option>
                        </select>
                    </div>
                </div>
                <div class="f13-field">
                    <label>Administrative and Organizational Constraints</label>
                    <textarea name="admin_constraints" class="f13-input" rows="3" placeholder="Enter any administrative or organizational constraints faced...">{{ $report->admin_constraints }}</textarea>
                </div>
             </div>
        </div>

        <div x-show="currentTab === 4" class="f13-tab-pane" style="display: none;">
             <div class="f13-section">
                <h3 class="f13-section-title">6-10. Development and Improvement</h3>
                <div class="f13-table-wrapper">
                    <div class="f13-table-header">
                        <h4 class="f13-table-title">Development Plan for Next Year</h4>
                        <button type="button" @click="addRow('action_plan')" class="f13-btn-add">+ Add Item</button>
                    </div>
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB;">
                                <th style="padding: 12px; text-align:left;">Development Area</th>
                                <th style="padding: 12px; text-align:left;">Development Description</th>
                                <th style="padding: 12px; width: 60px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in action_plan" :key="index">
                                <tr style="border-bottom: 1px solid #F3F4F6;">
                                    <td style="padding: 12px;"><input type="text" :name="'action_plan['+index+'][area]'" x-model="item.area" class="f13-input"></td>
                                    <td style="padding: 12px;"><input type="text" :name="'action_plan['+index+'][action]'" x-model="item.action" class="f13-input"></td>
                                    <td style="padding: 12px; text-align: center;">
                                        <button type="button" @click="removeRow('action_plan', index)" style="background:none; border:none; color:#EF4444; cursor:pointer;"><i data-lucide="trash-2" style="width:18px;height:18px;"></i></button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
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
                { icon: '<i data-lucide="info" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i>', title: 'A - Basic' },
                { icon: '<i data-lucide="bar-chart-2" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i>', title: 'B1 - Stats' },
                { icon: '<i data-lucide="book-open" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i>', title: 'B2 - Teaching' },
                { icon: '<i data-lucide="tool" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i>', title: 'B3-5 - Resources' },
                { icon: '<i data-lucide="trending-up" style="width:18px;height:18px;display:inline-block;vertical-align:text-bottom;margin-right:4px;"></i>', title: 'B6-10 - Development' }
            ],
            basic_info: @json($report->basic_info ?: []),
            student_statistics: @json($report->student_statistics ?: []),
            teaching_info: @json($report->teaching_info ?: []),
            resources_info: @json($report->resources_info ?: []),
            development_implementation: @json($report->development_implementation ?: []),
            action_plan: @json($report->action_plan ?: []),

            addRow(type) {
                if (type === 'topics') this.teaching_info.topics.push({ topic: '', taught: true });
                else if (type === 'action_plan') this.action_plan.push({ area: '', action: '', timing: '', responsible: '' });
                this.$nextTick(() => lucide.createIcons());
            },
            removeRow(type, index) {
                if (type === 'topics' && this.teaching_info.topics.length > 1) this.teaching_info.topics.splice(index, 1);
                else if (type === 'action_plan' && this.action_plan.length > 1) this.action_plan.splice(index, 1);
            }
        }
    }
</script>
@endpush
@endsection
