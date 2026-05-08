<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_specifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            
            $table->enum('status', ['draft', 'under_review', 'approved', 'rejected'])->default('draft');
            $table->text('rejection_reason')->nullable();
            $table->text('admin_comments')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->string('academic_year')->nullable();
            $table->json('basic_info')->nullable(); // hours (lectures, tutorials, practicals)
            
            $table->text('course_objectives')->nullable();
            
            $table->json('ilos_knowledge')->nullable();
            $table->json('ilos_intellectual')->nullable();
            $table->json('ilos_professional')->nullable();
            $table->json('ilos_general')->nullable();
            
            $table->json('course_content')->nullable(); // Weekly topics array
            
            $table->json('teaching_methods')->nullable();
            $table->json('assessment_methods')->nullable();
            
            $table->text('references')->nullable();
            $table->json('prerequisites')->nullable();

            $table->string('signatory_name')->nullable();
            $table->date('signatory_date')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_specifications');
    }
};
