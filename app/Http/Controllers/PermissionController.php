<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        return view('permissions.index', [
            'permissions' => Role::withCount('users')->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    return view('permissions.create', [
        'roles' => Role::all(),
        'users' => User::all(),
    ]);
} 

public function store(Request $request)
{
    $data = $request->validate([
        'role_id' => 'required|exists:roles,id',
        'users' => 'required|array|min:1',
        'users.*' => 'exists:users,id',
    ]);

    $role = Role::findOrFail($data['role_id']);

    // ربط المستخدمين بالدور
    $role->users()->syncWithoutDetaching($data['users']);

    return redirect()->route('permissions.index')->with('success', 'تم منح الدور بنجاح');
}

/**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        return view('roles.edit', [
            'role' => $role,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required',
            'permissions' => 'required|array|min:1',       
             ],[ 
                'name.required' => 'يجب كتابة الدور.',
                'permissions.required' => 'يجب إختيار صلاحيات.',
                'permissions.min' => 'يجب إختيار صلاحية واحدة على الأقل.',

             ]);

        $role->update([
            'name' => $request->name,
            'permissions' => $request->permissions ?? [],
        ]);
        return redirect()->route('roles.index')
               ->with('success', __('Role :name تم تحديثه بنجاح.', [
                'name' => $role->name
            ]));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('roles.index')->with('success', __('Role :name deleted successfully.', [
            'name' => $role->name
        ]));
    }
}
