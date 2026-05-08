<?php
$dir = __DIR__ . '/app/Models/';
$models = [
    'User' => [
        'translatable' => [],
        'softDeletes' => true,
    ],
    'University' => [
        'translatable' => ['name', 'description'],
        'softDeletes' => true,
    ],
    'Faculty' => [
        'translatable' => ['name'],
        'softDeletes' => true,
    ],
    'Department' => [
        'translatable' => ['name'],
        'softDeletes' => true,
    ],
    'AcademicProgram' => [
        'translatable' => ['name'],
        'softDeletes' => true,
    ],
    'ProgramSpecification' => [
        'translatable' => ['program_title', 'program_type', 'coordinator_name', 'general_objectives', 'academic_standards', 'reference_points', 'admission_requirements', 'completion_rules'],
        'softDeletes' => true,
    ],
    'LearningOutcome' => [
        'translatable' => ['description'],
        'softDeletes' => true,
    ],
    'Course' => [
        'translatable' => ['name'],
        'softDeletes' => true,
    ],
    'CourseType' => [
        'translatable' => ['name'],
        'softDeletes' => true,
    ],
    'ProgramLevel' => [
        'translatable' => ['name'],
        'softDeletes' => true,
    ],
    'ProgramCourse' => [
        'translatable' => [],
        'softDeletes' => true,
    ],
    'ProgramEvaluationStakeholder' => [
        'translatable' => ['name'],
        'softDeletes' => true,
    ],
    'ProgramEvaluationMethod' => [
        'translatable' => ['method', 'sample'],
        'softDeletes' => true,
    ],
    'SkillMatrix' => [
        'translatable' => [],
        'softDeletes' => true,
    ],
    'CourseContent' => [
        'translatable' => ['topic'],
        'softDeletes' => true,
        'custom' => <<<PHP
    protected \$fillable = ['course_id', 'topic', 'hours_theory', 'hours_practical', 'hours_exercise'];

    public function course()
    {
        return \$this->belongsTo(Course::class);
    }
PHP
    ],
];

foreach ($models as $className => $config) {
    $file = $dir . $className . '.php';
    if (file_exists($file)) {
        $content = file_get_contents($file);

        $uses = [];
        $traits = [];
        
        if ($config['softDeletes']) {
            if (strpos($content, 'Illuminate\Database\Eloquent\SoftDeletes') === false) {
                $uses[] = 'use Illuminate\Database\Eloquent\SoftDeletes;';
            }
            if (strpos($content, 'use SoftDeletes') === false) {
                $traits[] = 'SoftDeletes';
            }
        }

        if (!empty($config['translatable'])) {
            if (strpos($content, 'Spatie\Translatable\HasTranslations') === false) {
                $uses[] = 'use Spatie\Translatable\HasTranslations;';
            }
            if (strpos($content, 'use HasTranslations') === false) {
                $traits[] = 'HasTranslations';
            }
        }

        // Add uses
        if (!empty($uses)) {
            $content = preg_replace('/(namespace App\\\\Models;)/', "$1\n\n" . implode("\n", $uses), $content);
        }

        // Add traits
        if (!empty($traits)) {
            // Find existing traits
            if (preg_match('/use HasFactory([^;]*);/', $content, $matches)) {
                $existingTraits = trim($matches[1]);
                $newTraits = "use HasFactory" . $existingTraits . ", " . implode(', ', $traits) . ";";
                $content = str_replace($matches[0], $newTraits, $content);
            } else if (preg_match('/class\s+' . $className . '.*?\{/', $content, $matches)) {
                // For models without HasFactory
                $content = preg_replace('/(class\s+' . $className . '.*?\{)/', "$1\n    use " . implode(', ', $traits) . ";\n", $content);
            }
        }

        // Add translatable array
        if (!empty($config['translatable'])) {
            $translatableStr = "public \$translatable = ['" . implode("', '", $config['translatable']) . "'];";
            if (strpos($content, 'public $translatable') === false) {
                $content = preg_replace('/(class\s+' . $className . '.*?\{.*?\n)/s', "$1    " . $translatableStr . "\n\n", $content);
            }
        }

        if (isset($config['custom'])) {
            if (strpos($content, 'protected $fillable') === false) {
                $content = preg_replace('/(\}\s*)$/', "\n" . $config['custom'] . "\n$1", $content);
            }
        }

        file_put_contents($file, $content);
        echo "Updated $className\n";
    }
}
