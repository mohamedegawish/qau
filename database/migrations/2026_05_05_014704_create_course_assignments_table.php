<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop legacy pivot if it exists to avoid confusion
        Schema::dropIfExists('course_doctor');

        Schema::create('course_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The Doctor/Instructor
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('academic_year')->nullable();
            $table->string('semester')->nullable();
            $table->string('status')->default('active'); // active, inactive
            $table->timestamps();

            // Prevent duplicate assignments for same course/user/year/semester
            $table->unique(['course_id', 'user_id', 'academic_year', 'semester'], 'assignment_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_assignments');
    }
};
