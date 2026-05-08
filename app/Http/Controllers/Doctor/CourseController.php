<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $myCourses = $user->doctorCourses()
            ->with(['department.faculty', 'courseSpecification', 'courseReports'])
            ->paginate(15);

        return view('doctor.courses.index', compact('myCourses'));
    }
}
