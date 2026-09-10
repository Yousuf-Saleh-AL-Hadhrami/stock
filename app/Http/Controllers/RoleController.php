<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $this->authorize('roles.index');

        
        return view('roles.index', [
            'roles' => Role::withCount('users')->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      $this->authorize('roles.create');
        
        return view('roles.create', [
            'role' => new Role,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */public function store(Request $request)
{
      $this->authorize('roles.create');

    $data = $request->validate([
        'name' => 'required|string|max:255',
        'permissions' => 'required|array|min:1',
    ], [
        'name.required' => 'يجب كتابة اسم الدور.',
        'permissions.required' => 'يجب اختيار صلاحيات.',
        'permissions.min' => 'يجب اختيار صلاحية واحدة على الأقل.',
    ]);

    $role = Role::create([
        'name' => $data['name'],
        'permissions' => $data['permissions'], // هنا يتم إضافة الحقل permissions إلى قاعدة البيانات
    ]);

    return redirect()->route('roles.index')
       ->with('success', __('role_created', [
                'name' => $role->name
            ]));
}

    /**
     * Display the specified resource.
     */
public function show(Role $role)
{
      $this->authorize('roles.show');

    return view('roles.show', [
        'role' => $role->load('users'),
    ]);
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
      $this->authorize('roles.edit');

        return view('roles.edit', [
            'role' => $role,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, Role $role)
{
      $this->authorize('roles.edit');

    $validated = $request->validate([
        'name' => 'required',
        'permissions' => 'required|array|min:1',
    ], [
        'name.required' => 'يجب كتابة الدور.',
        'permissions.required' => 'يجب إختيار صلاحيات.',
        'permissions.min' => 'يجب إختيار صلاحية واحدة على الأقل.',
    ]);


    $role->fill([
        'name' => $validated['name'],
        'permissions' => $validated['permissions'] ?? [],
    ]);


    if (!$role->isDirty()) {
        return redirect()
            ->route('roles.index')
            ->with('info', 'لم يتم تعديل أي بيانات.');
    }


    $role->save();


    return redirect()
        ->route('roles.index')
        ->with('success', __('Role :name تم تحديثه بنجاح.', [
            'name' => $role->name
        ]));
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
       $this->authorize('roles.delete');

        $role->delete();

        return redirect()->route('roles.index')->with('success', __('Role :name deleted successfully.', [
            'name' => $role->name
        ]));
    }

    // or attachUsersToRole()
    public function assignRole()
    {
      $this->authorize('roles.assign_role');

       $roles = Role::all();
       $users = User::all();

       return view('roles.assign_roles', [
        'roles' => $roles,
        'users' => $users,
       ]);
    }

    public function assignRoleToUsers(Request $request)
{
    $data = $request->validate([
        'role_id' => 'required|exists:roles,id',
        'users' => 'required|array|min:1',
        'users.*' => 'exists:users,id',
    ]);

    $role = Role::findOrFail($data['role_id']);

    // $role->users()->sync($data['users']);
    $role->users()->syncWithoutDetaching($data['users']);

    return back()->with('success', 'تم تعيين الدور بنجاح');
}


public function removeUser(Role $role, User $user)
{
    $role->users()->detach($user->id);

    return back()->with('success', 'تم إزالة المستخدم من الدور');
}

}
