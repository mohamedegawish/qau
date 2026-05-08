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
        Schema::table('course_reports', function (Blueprint $table) {
            $table->json('basic_info')->nullable()->after('academic_year'); // specialization, level, units, committee, examiner, lecturers_count
            $table->json('teaching_info')->nullable()->after('student_statistics'); // topics_taught, content_completion, commitment, coverage, methods, assessment
            $table->json('resources_info')->nullable()->after('teaching_info'); // references, aid, materials
            $table->text('admin_constraints')->nullable()->after('resources_info');
            $table->text('external_reviewer_comments')->nullable()->after('student_evaluation_results');
            $table->json('development_implementation')->nullable()->after('external_reviewer_comments'); // implemented, not_implemented
            $table->json('action_plan')->nullable()->after('development_implementation');
        });
    }

    public function down(): void
    {
        Schema::table('course_reports', function (Blueprint $table) {
            $table->dropColumn([
                'basic_info',
                'teaching_info',
                'resources_info',
                'admin_constraints',
                'external_reviewer_comments',
                'development_implementation',
                'action_plan'
            ]);
        });
    }
};
