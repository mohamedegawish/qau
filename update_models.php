<?php
$dir = __DIR__ . '/app/Models/';
$models = [
    'University' => <<<PHP
    protected \$fillable = ['name', 'description'];

    public function faculties()
    {
        return \$this->hasMany(Faculty::class);
    }
PHP,
    'Faculty' => <<<PHP
    protected \$fillable = ['university_id', 'name'];

    public function university()
    {
        return \$this->belongsTo(University::class);
    }

    public function departments()
    {
        return \$this->hasMany(Department::class);
    }
PHP,
    'Department' => <<<PHP
    protected \$fillable = ['faculty_id', 'name'];

    public function faculty()
    {
        return \$this->belongsTo(Faculty::class);
    }

    public function academicPrograms()
    {
        return \$this->hasMany(AcademicProgram::class);
    }
PHP,
    'AcademicProgram' => <<<PHP
    protected \$fillable = ['department_id', 'name', 'degree', 'total_credits'];

    public function department()
    {
        return \$this->belongsTo(Department::class);
    }

    public function programSpecification()
    {
        return \$this->hasOne(ProgramSpecification::class);
    }
PHP,
    'ProgramSpecification' => <<<PHP
    protected \$fillable = [
        'academic_program_id', 'program_title', 'program_type', 'coordinator_name',
        'approval_date', 'general_objectives', 'academic_standards', 'reference_points',
        'admission_requirements', 'completion_rules'
    ];

    public function academicProgram()
    {
        return \$this->belongsTo(AcademicProgram::class);
    }

    public function learningOutcomes()
    {
        return \$this->hasMany(LearningOutcome::class);
    }

    public function programLevels()
    {
        return \$this->hasMany(ProgramLevel::class);
    }

    public function programCourses()
    {
        return \$this->hasMany(ProgramCourse::class);
    }

    public function evaluationMethods()
    {
        return \$this->hasMany(ProgramEvaluationMethod::class);
    }
PHP,
    'LearningOutcome' => <<<PHP
    protected \$fillable = ['program_specification_id', 'type', 'code', 'description'];

    public function programSpecification()
    {
        return \$this->belongsTo(ProgramSpecification::class);
    }
PHP,
    'Course' => <<<PHP
    protected \$fillable = ['code', 'name', 'contents'];

    public function programCourses()
    {
        return \$this->hasMany(ProgramCourse::class);
    }
PHP,
    'CourseType' => <<<PHP
    protected \$fillable = ['name'];

    public function programCourses()
    {
        return \$this->hasMany(ProgramCourse::class);
    }
PHP,
    'ProgramLevel' => <<<PHP
    protected \$fillable = ['program_specification_id', 'name', 'required_credits'];

    public function programSpecification()
    {
        return \$this->belongsTo(ProgramSpecification::class);
    }

    public function programCourses()
    {
        return \$this->hasMany(ProgramCourse::class);
    }
PHP,
    'ProgramCourse' => <<<PHP
    protected \$fillable = [
        'program_specification_id', 'course_id', 'course_type_id', 'program_level_id',
        'semester', 'hours_theory', 'hours_exercise', 'hours_practical', 'total_credits'
    ];

    public function programSpecification()
    {
        return \$this->belongsTo(ProgramSpecification::class);
    }

    public function course()
    {
        return \$this->belongsTo(Course::class);
    }

    public function courseType()
    {
        return \$this->belongsTo(CourseType::class);
    }

    public function programLevel()
    {
        return \$this->belongsTo(ProgramLevel::class);
    }
PHP,
    'ProgramEvaluationStakeholder' => <<<PHP
    protected \$fillable = ['name'];

    public function evaluationMethods()
    {
        return \$this->hasMany(ProgramEvaluationMethod::class, 'stakeholder_id');
    }
PHP,
    'ProgramEvaluationMethod' => <<<PHP
    protected \$fillable = ['program_specification_id', 'stakeholder_id', 'method', 'sample'];

    public function programSpecification()
    {
        return \$this->belongsTo(ProgramSpecification::class);
    }

    public function stakeholder()
    {
        return \$this->belongsTo(ProgramEvaluationStakeholder::class, 'stakeholder_id');
    }
PHP,
    'SkillMatrix' => <<<PHP
    protected \$fillable = ['program_specification_id', 'program_course_id', 'learning_outcome_id'];

    public function programSpecification()
    {
        return \$this->belongsTo(ProgramSpecification::class);
    }

    public function programCourse()
    {
        return \$this->belongsTo(ProgramCourse::class);
    }

    public function learningOutcome()
    {
        return \$this->belongsTo(LearningOutcome::class);
    }
PHP
];

foreach ($models as $className => $addition) {
    $file = $dir . $className . '.php';
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $pattern = '/(class\s+' . $className . '\s+extends\s+Model\s*\{)(.*?)(\/\/)/s';
        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, "$1\n    " . $addition . "\n", $content);
            file_put_contents($file, $content);
            echo "Updated $className\n";
        }
    }
}
