<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_ilos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('category'); // knowledge, intellectual, professional, general
            $table->string('code'); // a1, b2, etc.
            $table->text('description');
            $table->timestamps();
        });

        // Add additional fields to course_specifications for higher fidelity
        Schema::table('course_specifications', function (Blueprint $table) {
            $table->json('assessment_schedule')->nullable()->after('assessment_methods');
            $table->json('assessment_weighting')->nullable()->after('assessment_schedule');
            // We'll keep existing fields but treat them as the source of truth for dynamic structures
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_ilos');
        Schema::table('course_specifications', function (Blueprint $table) {
            $table->dropColumn(['assessment_schedule', 'assessment_weighting']);
        });
    }
};
