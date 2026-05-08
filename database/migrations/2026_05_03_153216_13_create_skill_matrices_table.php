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
        Schema::create('skill_matrices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_specification_id')->constrained('program_specifications')->cascadeOnDelete();
            $table->foreignId('program_course_id')->constrained('program_courses')->cascadeOnDelete();
            $table->foreignId('learning_outcome_id')->constrained('learning_outcomes')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_matrices');
    }
};
