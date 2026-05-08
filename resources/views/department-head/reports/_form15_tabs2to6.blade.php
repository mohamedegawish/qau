{{-- TAB 2: Statistics --}}
<div id="r2" class="f13-panel" style="display:none"
     x-data="{
        stats: {{ json_encode($report->statistics_data ?? ['students_enrolled'=>'','students_passed'=>'','success_rate'=>'','enrollment_trend'=>'','exam_results'=>'','grades_distribution'=>'']) }}
     }">
    <h3>B-1: Statistics (Latest Cohort)</h3>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem">
        <div class="f13-fg"><label>Number of Enrolled Students</label><input type="number" class="f13-input" name="statistics_data[students_enrolled]" x-model="stats.students_enrolled"></div>
        <div class="f13-fg"><label>Number of Passed Students</label><input type="number" class="f13-input" name="statistics_data[students_passed]" x-model="stats.students_passed"></div>
        <div class="f13-fg"><label>Success Rate (%)</label><input class="f13-input" name="statistics_data[success_rate]" x-model="stats.success_rate"></div>
        <div class="f13-fg"><label>Enrollment Trend (Last 3 Years)</label><input class="f13-input" name="statistics_data[enrollment_trend]" x-model="stats.enrollment_trend" placeholder="Increase / Decrease / Stable"></div>
    </div>
    <div class="f13-fg">
        <label>Exam Results (Success % and Grade Distribution)</label>
        <textarea class="f13-ta" name="statistics_data[exam_results]" x-model="stats.exam_results" placeholder="Summarize exam results..."></textarea>
    </div>
    <div class="f13-fg">
        <label>Grade Distribution</label>
        <textarea class="f13-ta" name="statistics_data[grades_distribution]" x-model="stats.grades_distribution" placeholder="Example: Excellent 20%, Very Good 30%..."></textarea>
    </div>
</div>

{{-- TAB 3: Academic Standards --}}
<div id="r3" class="f13-panel" style="display:none"
     x-data="{
        std: {{ json_encode($report->academic_standards_data ?? ['reference_standards'=>'','knowledge'=>'','professional'=>'','general'=>'','student_support'=>'','program_guide'=>'','review_system'=>'']) }}
     }">
    <h3>B-2: Academic Standards and Outcomes</h3>
    <div class="f13-fg"><label>a. Adopted Academic Reference Standards</label><textarea class="f13-ta" name="academic_standards_data[reference_standards]" x-model="std.reference_standards"></textarea></div>
    
    <h4 style="font-size:.9rem;color:var(--pr);margin:1rem 0 .5rem">b. Achievement Extent of Targeted Outcomes</h4>
    <div class="f13-fg"><label>Information and Concepts</label><textarea class="f13-ta" name="academic_standards_data[knowledge]" x-model="std.knowledge"></textarea></div>
    <div class="f13-fg"><label>Professional Skills</label><textarea class="f13-ta" name="academic_standards_data[professional]" x-model="std.professional"></textarea></div>
    <div class="f13-fg"><label>General Skills</label><textarea class="f13-ta" name="academic_standards_data[general]" x-model="std.general"></textarea></div>

    <h4 style="font-size:.9rem;color:var(--wa);margin:1rem 0 .5rem">Other Systems & Facilities</h4>
    <div class="f13-fg"><label>c. Student Support & Academic Advising</label><textarea class="f13-ta" name="academic_standards_data[student_support]" x-model="std.student_support"></textarea></div>
    <div class="f13-fg"><label>d. Program Guide & Distribution</label><textarea class="f13-ta" name="academic_standards_data[program_guide]" x-model="std.program_guide"></textarea></div>
    <div class="f13-fg"><label>e. Outcome Review & Assessment System</label><textarea class="f13-ta" name="academic_standards_data[review_system]" x-model="std.review_system"></textarea></div>
</div>

{{-- TAB 4: Assessment & Resources --}}
<div id="r4" class="f13-panel" style="display:none"
     x-data="{
        assess: {{ json_encode($report->student_assessment_data ?? ['tools'=>'','timings'=>'','external_reviewer'=>'']) }},
        res: {{ json_encode($report->learning_resources_data ?? ['faculty_ratio'=>'','library'=>'','labs'=>'','it'=>'','labor_market'=>'']) }}
     }">
    <h3>B-3: Student Assessment & B-4: Learning Resources</h3>
    
    <h4 style="font-size:.9rem;color:var(--pr);margin:1rem 0 .5rem">B-3: Student Assessment</h4>
    <div class="f13-fg"><label>a. Assessment Tools & Suitability</label><textarea class="f13-ta" name="student_assessment_data[tools]" x-model="assess.tools"></textarea></div>
    <div class="f13-fg"><label>b. Assessment Timings</label><textarea class="f13-ta" name="student_assessment_data[timings]" x-model="assess.timings"></textarea></div>
    <div class="f13-fg"><label>c. External Reviewer/Examiner Comments (if any)</label><textarea class="f13-ta" name="student_assessment_data[external_reviewer]" x-model="assess.external_reviewer"></textarea></div>

    <h4 style="font-size:.9rem;color:var(--su);margin:1.5rem 0 .5rem">B-4: Learning Resources Adequacy</h4>
    <div class="f13-fg"><label>a. Faculty-to-Student Ratio</label><input class="f13-input" name="learning_resources_data[faculty_ratio]" x-model="res.faculty_ratio"></div>
    <div class="f13-fg"><label>b. Library & Reference Availability</label><textarea class="f13-ta" name="learning_resources_data[library]" x-model="res.library"></textarea></div>
    <div class="f13-fg"><label>c. Labs & Workshops</label><textarea class="f13-ta" name="learning_resources_data[labs]" x-model="res.labs"></textarea></div>
    <div class="f13-fg"><label>d. Computers & IT</label><textarea class="f13-ta" name="learning_resources_data[it]" x-model="res.it"></textarea></div>
    <div class="f13-fg"><label>e. Collaboration with Labor Market & Training</label><textarea class="f13-ta" name="learning_resources_data[labor_market]" x-model="res.labor_market"></textarea></div>
</div>

{{-- TAB 5: Quality Management --}}
<div id="r5" class="f13-panel" style="display:none"
     x-data="{
        qm: {{ json_encode($report->quality_management_data ?? ['admin_system'=>'','weaknesses'=>'','strengths'=>'','student_feedback'=>'','other_feedback'=>'']) }}
     }">
    <h3>B-5: Quality Management and Development</h3>
    <div class="f13-fg"><label>a. Administrative System Effectiveness</label><textarea class="f13-ta" name="quality_management_data[admin_system]" x-model="qm.admin_system"></textarea></div>
    <div class="f13-fg"><label>b. Weaknesses & Difficulties</label><textarea class="f13-ta" name="quality_management_data[weaknesses]" x-model="qm.weaknesses"></textarea></div>
    <div class="f13-fg"><label>c. Strengths & Good Practices</label><textarea class="f13-ta" name="quality_management_data[strengths]" x-model="qm.strengths"></textarea></div>
    <div class="f13-fg"><label>d. Student Survey Results</label><textarea class="f13-ta" name="quality_management_data[student_feedback]" x-model="qm.student_feedback"></textarea></div>
    <div class="f13-fg"><label>e. Employer/Stakeholder Comments</label><textarea class="f13-ta" name="quality_management_data[other_feedback]" x-model="qm.other_feedback"></textarea></div>
</div>

{{-- TAB 6: Development Proposals --}}
<div id="r6" class="f13-panel" style="display:none"
     x-data="{
        props: {{ json_encode($report->development_proposals_data ?? [['area'=>'','proposal'=>'','responsible'=>'','timing'=>'']]) }}
     }">
    <h3>B-6: Program Development Proposals (Action Plan)</h3>
    <div class="f13-section-hint">💡 Specify development areas (e.g., structure, new courses, training, etc.), proposals, and responsible person.</div>
    <div style="overflow-x:auto">
        <table class="f13-table">
            <thead>
                <tr>
                    <th>Development Area</th>
                    <th>Proposal / Action</th>
                    <th>Responsible Person</th>
                    <th>Timing</th>
                    <th style="width:40px"></th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(p,i) in props" :key="'p'+i">
                    <tr>
                        <td><input :name="'development_proposals_data['+i+'][area]'" x-model="p.area" placeholder="Example: Add new course"></td>
                        <td><input :name="'development_proposals_data['+i+'][proposal]'" x-model="p.proposal"></td>
                        <td><input :name="'development_proposals_data['+i+'][responsible]'" x-model="p.responsible"></td>
                        <td><input :name="'development_proposals_data['+i+'][timing]'" x-model="p.timing" placeholder="Next Semester"></td>
                        <td><button type="button" class="f13-btn-da" @click="props.splice(i,1)" x-show="props.length>1">✕</button></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
    <button type="button" class="f13-btn-sm" style="margin-top:.5rem" @click="props.push({area:'',proposal:'',responsible:'',timing:''})">+ Add Proposal</button>
</div>
