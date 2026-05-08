<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            
            $table->enum('status', ['draft', 'under_review', 'approved', 'rejected'])->default('draft');
            $table->text('rejection_reason')->nullable();
            $table->text('admin_comments')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->string('academic_year')->nullable();
            
            $table->json('student_statistics')->nullable(); // Enrolled, passed, success rate, grades distribution
            $table->text('course_effectiveness')->nullable();
            $table->text('difficulties')->nullable();
            $table->json('development_proposals')->nullable();
            $table->text('student_evaluation_results')->nullable();

            $table->string('signatory_name')->nullable();
            $table->date('signatory_date')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_reports');
    }
};
