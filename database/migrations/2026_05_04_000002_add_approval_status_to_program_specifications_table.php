<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_specifications', function (Blueprint $table) {
            $table->enum('status', ['draft', 'under_review', 'approved', 'rejected'])
                  ->default('draft')
                  ->after('academic_program_id');
            $table->text('rejection_reason')->nullable()->after('status');
            $table->text('admin_comments')->nullable()->after('rejection_reason');
            $table->timestamp('submitted_at')->nullable()->after('admin_comments');
        });
    }

    public function down(): void
    {
        Schema::table('program_specifications', function (Blueprint $table) {
            $table->dropColumn(['status', 'rejection_reason', 'admin_comments', 'submitted_at']);
        });
    }
};
