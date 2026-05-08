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
        Schema::create('program_evaluation_methods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_specification_id')->constrained('program_specifications')->cascadeOnDelete();
            $table->foreignId('stakeholder_id')->constrained('program_evaluation_stakeholders')->cascadeOnDelete();
            $table->json('method'); // Questionnaire, Interview, etc.
            $table->json('sample')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_evaluation_methods');
    }
};
