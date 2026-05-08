<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentHead\AssignDoctorsRequest;
use App\Http\Requests\DepartmentHead\StoreCourseRequest;
use App\Http\Requests\DepartmentHead\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Department;
use App\Models\User;

class CourseController extends Controller
{
    private function getDepartment()
    {
        $department = Department::where('head_id', auth()->id())->first();
        abort_unless($department, 403, 'You have not been assigned as a department head yet.');
        return $department;
    }

    public function index()
    {
        $department = $this->getDepartment();

        $courses = Course::where('department_id', $department->id)
            ->with(['content', 'doctors'])
            ->latest()
            ->get();

        $stats = [
            'total'     => $courses->count(),
            'active'    => $courses->where('is_active', true)->count(),
            'submitted' => $courses->filter(fn($c) => $c->content?->status === 'submitted')->count(),
            'approved'  => $courses->filter(fn($c) => $c->content?->status === 'approved')->count(),
        ];

        return view('department-head.courses.index', compact('courses', 'department', 'stats'));
    }

    public function create()
    {
        $department = $this->getDepartment();
        return view('department-head.courses.create', compact('department'));
    }

    public function store(StoreCourseRequest $request)
    {
        $department = $this->getDepartment();

        $data = $request->validated();
        $data['department_id'] = $department->id;

        $course = Course::create($data);

        return redirect()->route('dh.courses.show', $course)
            ->with('success', 'Course added successfully. You can now assign doctors.');
    }

    public function show(Course $course)
    {
        $this->authorizeCourse($course);

        $course->load(['department', 'instructors', 'content.submittedBy']);
        
        // Now any doctor in the entire system can be assigned to any course
        $availableDoctors = User::role(['doctor', 'department_head'])->with('department')->get();

        return view('department-head.courses.show', compact('course', 'availableDoctors'));
    }

    public function edit(Course $course)
    {
        $this->authorizeCourse($course);
        $department = $this->getDepartment();
        return view('department-head.courses.edit', compact('course', 'department'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $this->authorizeCourse($course);
        $course->update($request->validated());

        return redirect()->route('dh.courses.show', $course)
            ->with('success', 'Course data updated successfully.');
    }

    public function destroy(Course $course)
    {
        $this->authorizeCourse($course);
        $course->delete();

        return redirect()->route('dh.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    public function assignDoctors(AssignDoctorsRequest $request, Course $course)
    {
        $this->authorizeCourse($course);

        $data = $request->validated();
        $assignments = [];
        foreach($data['doctor_ids'] as $id) {
            $assignments[$id] = [
                'assigned_by' => auth()->id(),
                'academic_year' => date('Y') . '-' . (date('Y')+1), // Default current year
                'semester' => 'First', // Default
                'status' => 'active'
            ];
        }

        $course->instructors()->sync($assignments);

        return back()->with('success', 'Instructors assigned to the course successfully.');
    }

    private function authorizeCourse(Course $course): void
    {
        $department = $this->getDepartment();
        abort_unless($course->department_id === $department->id, 403, 'You do not have permission to access this course.');
    }
}
