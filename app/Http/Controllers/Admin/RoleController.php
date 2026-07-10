<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::paginate(10);
        return view('admin.roles.index',compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('admin.roles.create',compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255|unique:roles,name',
            'display_name'=>'required|string|max:255',
            'description'=>'nullable|string|max:255',
            
        ]);

        $role = Role::create([
           'name'=>$request->input('name'),
           'display_name'=>$request->input('display_name'),
           'description'=>$request->input('description'), 
        ]);

        $role->givePermissions($request->input('permissions_id'));

        return redirect()->route('admin.roles.index')->with([
            'message' => 'Role created successfully',
            'type' => 'success'
        ]);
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
    public function edit(string $id)
    {
        try{
            $role = Role::findOrFail($id);
            $permissions = Permission::all();
            $rolePermissions = $role->permissions()->get()->pluck('id')->toArray();
            return view('admin.roles.edit',compact('role','permissions','rolePermissions'));
        }catch(ModelNotFoundException $e){
            return redirect()->route('admin.role.index')->with([
                'message' => 'Role not found',
                'type' => 'danger'
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);
        $request->validate([
            'name'=>'required|string|max:255|unique:roles,name,' . $role->id,
            'display_name'=>'required|string|max:255',
            'description'=>'nullable|string|max:255',
            
        ]);

        $role->update([
            'name' => $request->input('name'),
                'display_name' => $request->input('display_name'),
                'description' => $request->input('description'),
        ]);

        $role->syncPermissions($request->input('permissions_id'));
        return redirect()->route('admin.roles.index')->with([
            'message' => 'Role updated successfully',
            'type' => 'success'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);
        $role->permissions()->detach($role->permissions()->get()->pluck('id')->toArray());
        $role->delete();
        return redirect()->route('admin.roles.index')->with([
            'message' => 'Role deleted successfully',
            'type' => 'success'
        ]);
    }
}
