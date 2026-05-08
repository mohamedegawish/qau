<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Department;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'department'])->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $departments = Department::all();
        $roles = Role::all();
        return view('admin.users.create', compact('departments', 'roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        
        $user = User::create($data);
        if ($request->filled('roles')) {
            $user->assignRole($request->roles);
        }

        if ($request->filled('course_ids')) {
            $assignments = [];
            foreach($request->course_ids as $courseId) {
                $assignments[$courseId] = [
                    'assigned_by' => auth()->id(),
                    'academic_year' => date('Y') . '-' . (date('Y')+1),
                    'semester' => 'First',
                    'status' => 'active'
                ];
            }
            $user->courses()->sync($assignments);
        }

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $departments = Department::all();
        $roles = Role::all();
        $courses = \App\Models\Course::with('department')->get();
        return view('admin.users.edit', compact('user', 'departments', 'roles', 'courses'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        if ($request->has('course_ids')) {
            $assignments = [];
            foreach($request->course_ids as $courseId) {
                $assignments[$courseId] = [
                    'assigned_by' => auth()->id(),
                    'academic_year' => date('Y') . '-' . (date('Y')+1),
                    'semester' => 'First',
                    'status' => 'active'
                ];
            }
            $user->courses()->sync($assignments);
        } else {
            $user->courses()->detach();
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'User status updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
