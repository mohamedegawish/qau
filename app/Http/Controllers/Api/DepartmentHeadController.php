<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\AssignDepartmentHeadRequest;
use Illuminate\Http\Request;

class DepartmentHeadController extends Controller
{
    public function assign(AssignDepartmentHeadRequest $request)
    {
        $user = User::findOrFail($request->user_id);
        
        $user->update([
            'department_id' => $request->department_id
        ]);

        if (!$user->hasRole('department_head')) {
            $user->assignRole('department_head');
        }

        return response()->json([
            'message' => 'Department head assigned successfully.',
            'user' => $user->load('department')
        ]);
    }
}
