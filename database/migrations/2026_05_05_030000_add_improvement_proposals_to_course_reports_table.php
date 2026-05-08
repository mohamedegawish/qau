<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('course_reports', 'improvement_proposals')) {
            Schema::table('course_reports', function (Blueprint $table) {
                $table->text('improvement_proposals')->nullable()->after('action_plan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('course_reports', 'improvement_proposals')) {
            Schema::table('course_reports', function (Blueprint $table) {
                $table->dropColumn('improvement_proposals');
            });
        }
    }
};
