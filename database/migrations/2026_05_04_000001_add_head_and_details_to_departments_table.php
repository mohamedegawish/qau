<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->foreignId('head_id')->nullable()->constrained('users')->nullOnDelete()->after('faculty_id');
            $table->text('description')->nullable()->after('name');
            $table->text('notes')->nullable()->after('description');
            $table->boolean('is_active')->default(true)->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['head_id']);
            $table->dropColumn(['head_id', 'description', 'notes', 'is_active']);
        });
    }
};
