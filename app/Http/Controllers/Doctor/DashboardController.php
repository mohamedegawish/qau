<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $myCourses = $user->courses()
            ->with(['department.faculty', 'courseSpecification'])
            ->get();

        $stats = [
            'total_assigned' => $myCourses->count(),
            'completed_specs' => $myCourses->filter(fn($c) => optional($c->courseSpecification)->status === 'approved')->count(),
            'under_review_specs' => $myCourses->filter(fn($c) => optional($c->courseSpecification)->status === 'under_review')->count(),
            'draft_specs' => $myCourses->filter(fn($c) => optional($c->courseSpecification)->status === 'draft')->count(),
            'rejected_specs' => $myCourses->filter(fn($c) => optional($c->courseSpecification)->status === 'rejected')->count(),
        ];

        // Notifications - basically looking for rejected or not started specs
        $notifications = [];
        foreach ($myCourses as $course) {
            $spec = $course->courseSpecification;
            if ($spec && $spec->status === 'rejected') {
                $notifications[] = [
                    'type' => 'danger',
                    'title' => 'Specification Rejected',
                    'message' => "The specification for course: {$course->getTranslation('name','en')} has been rejected. Please edit and resubmit.",
                    'link' => route('doctor.specifications.show', $course)
                ];
            } elseif (!$spec || $spec->status === 'draft') {
                $notifications[] = [
                    'type' => 'warning',
                    'title' => 'Incomplete Specification',
                    'message' => "Please complete the specification for course: {$course->getTranslation('name','en')}.",
                    'link' => route('doctor.specifications.show', $course)
                ];
            }
        }

        return view('doctor.dashboard', compact('stats', 'myCourses', 'notifications'));
    }
}
