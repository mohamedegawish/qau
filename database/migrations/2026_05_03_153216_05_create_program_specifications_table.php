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
        Schema::create('program_specifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_program_id')->constrained('academic_programs')->cascadeOnDelete();
            // Basic Info
            $table->json('program_title');
            $table->json('program_type'); // Single, Double, etc.
            $table->json('coordinator_name')->nullable();
            $table->date('approval_date')->nullable();
            
            // Text sections
            $table->json('general_objectives')->nullable();
            $table->json('academic_standards')->nullable();
            $table->json('reference_points')->nullable();
            $table->json('admission_requirements')->nullable();
            $table->json('completion_rules')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_specifications');
    }
};
