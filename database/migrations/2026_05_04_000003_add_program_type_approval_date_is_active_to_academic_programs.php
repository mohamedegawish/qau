<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_programs', function (Blueprint $table) {
            $table->enum('program_type', ['single', 'double', 'joint'])
                  ->default('single')
                  ->after('name');
            $table->date('approval_date')->nullable()->after('program_type');
            $table->boolean('is_active')->default(true)->after('approval_date');
        });
    }

    public function down(): void
    {
        Schema::table('academic_programs', function (Blueprint $table) {
            $table->dropColumn(['program_type', 'approval_date', 'is_active']);
        });
    }
};
