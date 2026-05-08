<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annual_faculty_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('academic_year');        // e.g. "2025-2026"
            $table->string('report_number')->nullable();
            $table->string('status')->default('draft'); // draft, submitted, approved

            // Section 1: Teaching Participation (Undergraduate)
            $table->json('undergraduate_courses')->nullable();  // [{name, code}]
            $table->boolean('described_courses')->default(false);
            $table->boolean('submitted_course_reports')->default(false);
            $table->boolean('converted_to_elearning')->default(false);
            $table->boolean('submitted_annual_plan')->default(false);
            $table->boolean('has_cv_online')->default(false);

            // Section 2: Postgraduate
            $table->json('postgraduate_courses')->nullable();   // [{name, code}]

            // Section 3: Scientific Production
            $table->unsignedSmallInteger('published_research_count')->default(0);
            $table->unsignedSmallInteger('authored_books_count')->default(0);
            $table->unsignedSmallInteger('translated_books_count')->default(0);
            $table->unsignedSmallInteger('supervised_theses_count')->default(0);
            $table->unsignedSmallInteger('research_projects_count')->default(0);
            $table->unsignedSmallInteger('seminars_count')->default(0);
            $table->unsignedSmallInteger('conferences_count')->default(0);

            // Section 4a: University Development (Committees / Projects)
            $table->json('university_committees')->nullable();  // [{name, entity}]

            // Section 4b: Community Service
            $table->json('community_activities')->nullable();   // [{activity, type}]

            // Section 5: Performance Development (free text)
            $table->text('performance_development')->nullable();

            // Signature
            $table->string('signatory_name')->nullable();
            $table->date('signatory_date')->nullable();

            // Approval metadata
            $table->text('rejection_reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
            $table->unique(['user_id', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annual_faculty_reports');
    }
};
