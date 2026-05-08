<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annual_faculty_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('academic_year'); // e.g. "2025-2026"
            $table->string('status')->default('draft'); // draft, submitted, approved, rejected

            // Section 1: Teaching
            $table->json('courses_to_teach')->nullable();       // [{code, name, semester, level}]
            $table->json('courses_to_develop')->nullable();     // [{code, name, development_areas}]

            // Section 2: Scientific Research
            $table->json('planned_research')->nullable();       // [{title, type, status, timeline}]
            $table->json('research_funding')->nullable();       // [{project, source, amount, status}]

            // Section 3: University & Community Service
            $table->json('university_activities')->nullable();  // [{activity, role, semester}]
            $table->json('university_other')->nullable();       // [{activity, details}]
            $table->json('community_consultations')->nullable();// [{title, type, scope}]
            $table->json('community_other')->nullable();        // [{activity, details}]

            // Section 4: Performance & Capacity Development
            $table->json('teaching_development')->nullable();   // [{area, method, timeline}]
            $table->json('other_development')->nullable();      // [{area, method, timeline}]

            // Signature
            $table->string('signatory_name')->nullable();
            $table->date('signatory_date')->nullable();

            // Approval
            $table->text('rejection_reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annual_faculty_plans');
    }
};
