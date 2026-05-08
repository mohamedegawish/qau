<?php
$dir = __DIR__ . '/database/migrations/';
$files = scandir($dir);

$replacements = [
    'create_universities_table' => <<<PHP
            \$table->id();
            \$table->json('name');
            \$table->json('description')->nullable();
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_faculties_table' => <<<PHP
            \$table->id();
            \$table->foreignId('university_id')->constrained()->cascadeOnDelete();
            \$table->json('name');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_departments_table' => <<<PHP
            \$table->id();
            \$table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            \$table->json('name');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_academic_programs_table' => <<<PHP
            \$table->id();
            \$table->foreignId('department_id')->constrained()->cascadeOnDelete();
            \$table->json('name');
            \$table->string('degree'); // e.g., Bachelor, Master
            \$table->integer('total_credits')->default(0);
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_program_specifications_table' => <<<PHP
            \$table->id();
            \$table->foreignId('academic_program_id')->constrained('academic_programs')->cascadeOnDelete();
            // Basic Info
            \$table->json('program_title');
            \$table->json('program_type'); // Single, Double, etc.
            \$table->json('coordinator_name')->nullable();
            \$table->date('approval_date')->nullable();
            
            // Text sections
            \$table->json('general_objectives')->nullable();
            \$table->json('academic_standards')->nullable();
            \$table->json('reference_points')->nullable();
            \$table->json('admission_requirements')->nullable();
            \$table->json('completion_rules')->nullable();
            
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_learning_outcomes_table' => <<<PHP
            \$table->id();
            \$table->foreignId('program_specification_id')->constrained('program_specifications')->cascadeOnDelete();
            \$table->enum('type', ['knowledge_understanding', 'intellectual_skills', 'professional_skills', 'general_skills']);
            \$table->string('code')->nullable(); // e.g., A1, B2
            \$table->json('description');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_course_types_table' => <<<PHP
            \$table->id();
            \$table->json('name'); // Mandatory, Transfer, Elective
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_courses_table' => <<<PHP
            \$table->id();
            \$table->string('code')->unique();
            \$table->json('name');
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_program_levels_table' => <<<PHP
            \$table->id();
            \$table->foreignId('program_specification_id')->constrained('program_specifications')->cascadeOnDelete();
            \$table->json('name'); // Level 1, Level 2
            \$table->integer('required_credits')->default(0);
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_program_courses_table' => <<<PHP
            \$table->id();
            \$table->foreignId('program_specification_id')->constrained('program_specifications')->cascadeOnDelete();
            \$table->foreignId('course_id')->constrained()->cascadeOnDelete();
            \$table->foreignId('course_type_id')->constrained()->cascadeOnDelete();
            \$table->foreignId('program_level_id')->nullable()->constrained()->cascadeOnDelete();
            
            \$table->integer('semester')->nullable();
            \$table->integer('hours_theory')->default(0);
            \$table->integer('hours_exercise')->default(0);
            \$table->integer('hours_practical')->default(0);
            \$table->integer('total_credits')->default(0);
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_program_evaluation_stakeholders_table' => <<<PHP
            \$table->id();
            \$table->json('name'); // Senior Students, Alumni, Employers
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_program_evaluation_methods_table' => <<<PHP
            \$table->id();
            \$table->foreignId('program_specification_id')->constrained('program_specifications')->cascadeOnDelete();
            \$table->foreignId('stakeholder_id')->constrained('program_evaluation_stakeholders')->cascadeOnDelete();
            \$table->json('method'); // Questionnaire, Interview, etc.
            \$table->json('sample')->nullable();
            \$table->timestamps();
            \$table->softDeletes();
PHP,
    'create_skill_matrices_table' => <<<PHP
            \$table->id();
            \$table->foreignId('program_specification_id')->constrained('program_specifications')->cascadeOnDelete();
            \$table->foreignId('program_course_id')->constrained('program_courses')->cascadeOnDelete();
            \$table->foreignId('learning_outcome_id')->constrained('learning_outcomes')->cascadeOnDelete();
            \$table->timestamps();
            \$table->softDeletes();
PHP
];

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        foreach ($replacements as $key => $replacement) {
            if (strpos($file, $key) !== false) {
                $content = file_get_contents($dir . $file);
                // Replace the Schema::create inner closure content
                $pattern = '/(Schema::create\(\'[^\']+\',\s*function\s*\(Blueprint\s*\$table\)\s*\{)(.*?)(\}\);)/s';
                $content = preg_replace($pattern, "$1\n" . $replacement . "\n        $3", $content);
                file_put_contents($dir . $file, $content);
                echo "Updated: $file\n";
            }
        }
    }
}
