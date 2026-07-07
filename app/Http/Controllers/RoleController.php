<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        return view('role.index');
    }

    public function create()
    {
        $permissions = Permission::all();
        return view('role.create', compact('permissions'));
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|max:255|unique:roles,name',
            'permission'   => 'required|array|min:1',
            'permission.*' => 'exists:permissions,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $role = Role::create([
                'name' => $request->name,
            ]);

            // Sync IDs cleanly
            $permissions = Permission::whereIn('id', $request->permission)->get();

            $role->syncPermissions($permissions);

            return response()->json([
                'success' => true,
                'message' => 'Role created successfully.',
                'role'    => $role,
            ], 201);

        } catch (\Exception $e) {
            Log::error('Role creation failed: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return response()->json([
                'success' => false,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Failed to create role.',
            ], 500);
        }
    }

    

}
