<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProgramCourse;
use App\Http\Requests\StoreProgramCourseRequest;
use App\Http\Resources\ProgramCourseResource;
use Illuminate\Http\Request;

class ProgramCourseController extends Controller
{
    public function store(StoreProgramCourseRequest $request)
    {
        $programCourse = ProgramCourse::create($request->validated());
        return new ProgramCourseResource($programCourse);
    }

    public function destroy(ProgramCourse $programCourse)
    {
        $programCourse->delete();
        return response()->noContent();
    }
}
