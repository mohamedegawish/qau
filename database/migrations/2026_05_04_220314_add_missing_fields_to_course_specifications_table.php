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
        Schema::table('course_specifications', function (Blueprint $table) {
            $table->text('teaching_methods_limited')->nullable()->after('teaching_methods');
            $table->json('skills_matrix')->nullable()->after('references');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_specifications', function (Blueprint $table) {
            $table->dropColumn(['teaching_methods_limited', 'skills_matrix']);
        });
    }
};
