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
        Schema::table('course_contents', function (Blueprint $table) {
            $table->text('objectives')->after('course_id')->nullable();
            $table->json('ilos')->after('objectives')->nullable();
            $table->json('weekly_plan')->after('ilos')->nullable();
            $table->text('textbooks')->after('weekly_plan')->nullable();
            $table->json('assessment_methods')->after('textbooks')->nullable();
            $table->json('teaching_methods')->after('assessment_methods')->nullable();
            $table->string('status')->after('teaching_methods')->default('not_started');
            $table->text('rejection_comment')->after('status')->nullable();
            $table->text('revision_comment')->after('rejection_comment')->nullable();
            $table->foreignId('submitted_by')->after('revision_comment')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by')->after('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->after('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->after('submitted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_contents', function (Blueprint $table) {
            $table->dropForeign(['submitted_by']);
            $table->dropForeign(['reviewed_by']);
            $table->dropColumn([
                'objectives', 'ilos', 'weekly_plan', 'textbooks', 
                'assessment_methods', 'teaching_methods', 'status', 
                'rejection_comment', 'revision_comment', 'submitted_by', 
                'reviewed_by', 'submitted_at', 'reviewed_at'
            ]);
        });
    }
};
