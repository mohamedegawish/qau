<?php

namespace App\Actions;

use App\Models\ProgramSpecification;
use App\Models\LearningOutcome;
use Illuminate\Support\Facades\DB;

class CreateProgramSpecificationAction
{
    public function execute(array $data): ProgramSpecification
    {
        return DB::transaction(function () use ($data) {
            $learningOutcomes = $data['learning_outcomes'] ?? [];
            unset($data['learning_outcomes']);

            $specification = ProgramSpecification::create($data);

            if (!empty($learningOutcomes)) {
                foreach ($learningOutcomes as $outcome) {
                    $specification->learningOutcomes()->create($outcome);
                }
            }

            return $specification->load('learningOutcomes');
        });
    }
}
