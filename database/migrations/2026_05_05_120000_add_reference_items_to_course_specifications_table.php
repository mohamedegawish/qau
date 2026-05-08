<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_specifications', function (Blueprint $table) {
            $table->json('reference_items')->nullable()->after('references');
        });
    }

    public function down(): void
    {
        Schema::table('course_specifications', function (Blueprint $table) {
            $table->dropColumn('reference_items');
        });
    }
};
