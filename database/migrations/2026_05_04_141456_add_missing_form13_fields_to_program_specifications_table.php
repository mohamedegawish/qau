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
        Schema::table('program_specifications', function (Blueprint $table) {
            // Making existing required fields nullable as they can be derived
            $table->longText('program_title')->nullable()->change();
            $table->longText('program_type')->nullable()->change();

            // Adding missing Form 13 fields
            if (!Schema::hasColumn('program_specifications', 'vision')) {
                $table->longText('vision')->nullable()->after('approval_date');
            }
            if (!Schema::hasColumn('program_specifications', 'mission')) {
                $table->longText('mission')->nullable()->after('vision');
            }
            if (!Schema::hasColumn('program_specifications', 'ilos')) {
                $table->longText('ilos')->nullable()->after('general_objectives');
            }
            if (!Schema::hasColumn('program_specifications', 'quality_assurance')) {
                $table->longText('quality_assurance')->nullable()->after('program_evaluation_summary');
            }
        });
    }

    public function down(): void
    {
        Schema::table('program_specifications', function (Blueprint $table) {
            $table->longText('program_title')->nullable(false)->change();
            $table->longText('program_type')->nullable(false)->change();
            $table->dropColumn(['vision', 'mission', 'ilos', 'quality_assurance']);
        });
    }
};
