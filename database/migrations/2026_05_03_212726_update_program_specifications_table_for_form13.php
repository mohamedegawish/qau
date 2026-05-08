<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('program_specifications', function (Blueprint $table) {
            // A- Basic Information
            // Existing: program_title, program_type, coordinator_name, approval_date
            
            // B- Specialized Information
            // Existing: general_objectives, academic_standards, reference_points, admission_requirements, completion_rules
            
            // 4. Program Structure & Required Credits
            $table->json('program_structure')->nullable()->comment('Program duration in hours and course percentages: Required, Elective, Transitional');
            $table->json('courses_distribution')->nullable()->comment('Course percentages: Basic sciences, Social, Specialization, Computer, etc.');

            // 5. Program Levels (Summarized overview if needed here, but detailed in separate table)
            // 6. Course Table (Detailed in program_courses table)
            // 7. Course Contents (Detailed in course_contents table)
            // 8. Admission Requirements (Existing)
            // 9. Completion Rules (Existing)
            
            // 10. Student Assessment Methods
            $table->json('student_assessment_methods')->nullable()->comment('Student assessment methods and what outcomes they measure');
            
            // 11. Program Evaluation Methods (Summarized here, detailed in separate table)
            $table->json('program_evaluation_summary')->nullable()->comment('Program evaluation methods summary: Students, Graduates, etc.');
        });
    }

    public function down(): void
    {
        Schema::table('program_specifications', function (Blueprint $table) {
            $table->dropColumn([
                'program_structure',
                'courses_distribution',
                'student_assessment_methods',
                'program_evaluation_summary'
            ]);
        });
    }
};
