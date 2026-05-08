<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\PdfGeneratorService;

class PdfController extends Controller
{
    public function generateCourseSpecification(Course $course)
    {
        $spec = $course->courseSpecification;
        if (! $spec) {
            abort(404, 'Specification not found');
        }

        return PdfGeneratorService::courseSpecification($spec)
            ->stream($course->code.'_Specification.pdf', ['Attachment' => false]);
    }
}
