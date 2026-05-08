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
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('department_id')->after('id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('credits')->after('name')->default(3);
            $table->json('description')->after('credits')->nullable();
            $table->enum('course_type', ['required', 'elective', 'transitional'])->after('description')->default('required');
            $table->boolean('is_active')->after('course_type')->default(true);

            // Change unique constraint from ['code'] to ['department_id', 'code']
            $table->dropUnique(['code']);
            $table->unique(['department_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropUnique(['department_id', 'code']);
            $table->unique(['code']);
            $table->dropColumn(['department_id', 'credits', 'description', 'course_type', 'is_active']);
        });
    }
};
