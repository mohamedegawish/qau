<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProgramSpecification;
use App\Http\Requests\StoreProgramSpecificationRequest;
use App\Http\Resources\ProgramSpecificationResource;
use App\Actions\CreateProgramSpecificationAction;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProgramSpecificationController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', ProgramSpecification::class);
        $specifications = ProgramSpecification::with('academicProgram')->get();
        return ProgramSpecificationResource::collection($specifications);
    }

    public function store(StoreProgramSpecificationRequest $request, CreateProgramSpecificationAction $action)
    {
        // Find academic program to check authorization
        $academicProgram = \App\Models\AcademicProgram::findOrFail($request->academic_program_id);
        
        // Create a dummy model to check policy
        $dummySpec = new ProgramSpecification();
        $dummySpec->setRelation('academicProgram', $academicProgram);
        $this->authorize('create', $dummySpec);

        $specification = $action->execute($request->validated());
        return new ProgramSpecificationResource($specification);
    }

    public function show(ProgramSpecification $programSpecification)
    {
        $this->authorize('view', $programSpecification);
        return new ProgramSpecificationResource($programSpecification->load(['academicProgram', 'learningOutcomes', 'programLevels', 'programCourses.course', 'programCourses.courseType', 'evaluationMethods']));
    }

    public function update(StoreProgramSpecificationRequest $request, ProgramSpecification $programSpecification)
    {
        $this->authorize('update', $programSpecification);
        
        $data = $request->validated();
        
        \Illuminate\Support\Facades\DB::transaction(function () use ($programSpecification, $data) {
            $learningOutcomes = $data['learning_outcomes'] ?? null;
            unset($data['learning_outcomes']);

            $programSpecification->update($data);

            if ($learningOutcomes !== null) {
                $programSpecification->learningOutcomes()->delete(); // Re-create for simplicity
                foreach ($learningOutcomes as $outcome) {
                    $programSpecification->learningOutcomes()->create($outcome);
                }
            }
        });

        return new ProgramSpecificationResource($programSpecification->load(['academicProgram', 'learningOutcomes']));
    }

    public function destroy(ProgramSpecification $programSpecification)
    {
        $this->authorize('delete', $programSpecification);
        $programSpecification->delete();
        return response()->noContent();
    }
}
