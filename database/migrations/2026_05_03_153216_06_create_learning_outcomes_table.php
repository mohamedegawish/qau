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
        Schema::create('learning_outcomes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_specification_id')->constrained('program_specifications')->cascadeOnDelete();
            $table->enum('type', ['knowledge_understanding', 'intellectual_skills', 'professional_skills', 'general_skills']);
            $table->string('code')->nullable(); // e.g., A1, B2
            $table->json('description');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_outcomes');
    }
};
