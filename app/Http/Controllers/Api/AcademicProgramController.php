<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Http\Requests\StoreAcademicProgramRequest;
use App\Http\Requests\UpdateAcademicProgramRequest;
use App\Http\Resources\AcademicProgramResource;
use App\Actions\CreateAcademicProgramAction;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AcademicProgramController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', AcademicProgram::class);
        $programs = AcademicProgram::with('department')->get();
        return AcademicProgramResource::collection($programs);
    }

    public function store(StoreAcademicProgramRequest $request, CreateAcademicProgramAction $action)
    {
        $this->authorize('create', AcademicProgram::class);
        $program = $action->execute($request->validated());
        return new AcademicProgramResource($program);
    }

    public function show(AcademicProgram $academicProgram)
    {
        $this->authorize('view', $academicProgram);
        return new AcademicProgramResource($academicProgram->load('department', 'programSpecification'));
    }

    public function update(UpdateAcademicProgramRequest $request, AcademicProgram $academicProgram)
    {
        $this->authorize('update', $academicProgram);
        $academicProgram->update($request->validated());
        return new AcademicProgramResource($academicProgram);
    }

    public function destroy(AcademicProgram $academicProgram)
    {
        $this->authorize('delete', $academicProgram);
        $academicProgram->delete();
        return response()->noContent();
    }
}
