<?php

namespace Modules\AdminModule\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Crypt;
use Modules\AdminModule\Services\Role\RoleService;

class RoleModuleController extends Controller
{
    protected $roleService;

    public function __construct()
    {
        $this->roleService = new RoleService();
    }

    public function index()
    {
        $roles = $this->roleService->all()['data'];
        return view('adminmodule::roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = $this->roleService->allPermissions()['data'];
        return view('adminmodule::roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        return $this->roleService->create($request->all());
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $permissions = $this->roleService->allPermissions()['data'];
        $role = $this->roleService->find($id)['data'] ?? null;
        if (!$role) return back()->with('error', __('trans.not_found'));
        $role_permission = $role->permissions->pluck('id')->toArray();
        return view('adminmodule::roles.edit', compact('role', 'permissions', 'role_permission'));
    }

    public function update(Request $request, $id)
    {
        $request->request->add(['id' => $id]);
        return $this->roleService->update($request->all());
    }

    public function delete(Request $request)
    {
        return $this->roleService->delete($request->all());
    }
}
