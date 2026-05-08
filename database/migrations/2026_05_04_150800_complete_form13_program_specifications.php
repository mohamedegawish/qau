<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('program_specifications', function (Blueprint $table) {
            // B-2: Intended Learning Outcomes (ILOs) - 4 categories
            if (!Schema::hasColumn('program_specifications', 'ilos_knowledge')) {
                $table->json('ilos_knowledge')->nullable()->comment('A- Knowledge and Understanding');
            }
            if (!Schema::hasColumn('program_specifications', 'ilos_intellectual')) {
                $table->json('ilos_intellectual')->nullable()->comment('B- Intellectual Skills');
            }
            if (!Schema::hasColumn('program_specifications', 'ilos_professional')) {
                $table->json('ilos_professional')->nullable()->comment('C- Professional and Scientific Skills');
            }
            if (!Schema::hasColumn('program_specifications', 'ilos_general')) {
                $table->json('ilos_general')->nullable()->comment('D- General Skills');
            }

            // B-5: Program Structure - Duration
            if (!Schema::hasColumn('program_specifications', 'program_duration')) {
                $table->string('program_duration')->nullable()->comment('Program Duration');
            }

            // B-5: Program Levels
            if (!Schema::hasColumn('program_specifications', 'program_levels_data')) {
                $table->json('program_levels_data')->nullable()->comment('Program levels and required credits');
            }

            // B-6: Course Tables
            if (!Schema::hasColumn('program_specifications', 'required_courses_data')) {
                $table->json('required_courses_data')->nullable()->comment('Required courses table');
            }
            if (!Schema::hasColumn('program_specifications', 'transitional_courses_data')) {
                $table->json('transitional_courses_data')->nullable()->comment('Transitional courses table');
            }
            if (!Schema::hasColumn('program_specifications', 'elective_courses_data')) {
                $table->json('elective_courses_data')->nullable()->comment('Elective courses table');
            }

            // B-7: Course Contents Summary
            if (!Schema::hasColumn('program_specifications', 'course_contents_summary')) {
                $table->json('course_contents_summary')->nullable()->comment('Course contents summary');
            }

            // B-12: Skill & Knowledge Matrix
            if (!Schema::hasColumn('program_specifications', 'skill_matrix_data')) {
                $table->json('skill_matrix_data')->nullable()->comment('Skill and knowledge matrix');
            }

            // Signature
            if (!Schema::hasColumn('program_specifications', 'signatory_name')) {
                $table->string('signatory_name')->nullable()->comment('Program coordinator name');
            }
            if (!Schema::hasColumn('program_specifications', 'signatory_title')) {
                $table->string('signatory_title')->nullable()->comment('Job title');
            }
            if (!Schema::hasColumn('program_specifications', 'signatory_date')) {
                $table->date('signatory_date')->nullable()->comment('Signature date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('program_specifications', function (Blueprint $table) {
            $columns = [
                'ilos_knowledge', 'ilos_intellectual', 'ilos_professional', 'ilos_general',
                'program_duration', 'program_levels_data',
                'required_courses_data', 'transitional_courses_data', 'elective_courses_data',
                'course_contents_summary', 'skill_matrix_data',
                'signatory_name', 'signatory_title', 'signatory_date',
            ];
            foreach ($columns as $col) {
                if (Schema::hasColumn('program_specifications', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
