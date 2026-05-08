<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_program_id')->constrained()->cascadeOnDelete();
            
            // Header / Meta
            $table->string('academic_year')->nullable()->comment('Academic Year');
            $table->enum('status', ['draft', 'under_review', 'approved', 'rejected'])->default('draft');
            $table->text('rejection_reason')->nullable();
            $table->text('admin_comments')->nullable();
            $table->timestamp('submitted_at')->nullable();

            // A- Basic Information
            $table->json('program_title')->nullable()->comment('Program Title');
            $table->json('specialty')->nullable()->comment('Specialty');
            $table->string('duration')->nullable()->comment('Program Duration');
            $table->string('credit_hours')->nullable()->comment('Credit Hours');
            $table->json('examiners_committee_basis')->nullable()->comment('Basis of examiners committee');
            $table->json('external_examiner_system')->nullable()->comment('External examiner system');

            // B- Specialized Information
            $table->json('statistics_data')->nullable()->comment('1. Statistics');
            $table->json('academic_standards_data')->nullable()->comment('2. Academic Standards');
            $table->json('student_assessment_data')->nullable()->comment('3. Student Assessment');
            $table->json('learning_resources_data')->nullable()->comment('4. Learning Resources');
            $table->json('quality_management_data')->nullable()->comment('5. Quality Management and Development');
            $table->json('development_proposals_data')->nullable()->comment('6. Development Proposals');

            // Signature
            $table->string('signatory_name')->nullable()->comment('Responsible');
            $table->date('signatory_date')->nullable()->comment('Date');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_reports');
    }
};
