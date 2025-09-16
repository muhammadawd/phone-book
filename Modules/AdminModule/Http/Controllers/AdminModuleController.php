<?php

namespace Modules\AdminModule\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Crypt;
use Modules\AdminModule\Services\Admin\AdminService;
use Modules\AdminModule\Services\Branch\BranchService;
use Modules\AdminModule\Services\Role\RoleService;

class AdminModuleController extends Controller
{
    protected $adminService;
    protected $roleService;
    protected $branchService;

    public function __construct()
    {
        $this->adminService = new AdminService();
        $this->roleService = new RoleService();
        $this->branchService = new BranchService();
    }

    public function index(Request $request)
    {
        $request_data = $request->all();
        $admin = getAuthUser('admin');
        $request_data['paginated'] = 1;
        $admins = $this->adminService->all($request_data)['data'];
        return view('adminmodule::admins.index', compact('admins'));
    }

    public function create()
    {
        $branches = $this->branchService->all([])['data'];
        $roles = $this->roleService->all()['data'];
        return view('adminmodule::admins.create', compact('roles', 'branches'));
    }

    public function store(Request $request)
    {
        return $this->adminService->create($request->all());
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $admin = $this->adminService->find($id)['data'] ?? null;
        $branches = $this->branchService->all([])['data'];
        $roles = $this->roleService->all()['data'];
        if (!$admin) return back()->with('error', __('trans.not_found'));
        $admin_branches = $admin->branches->pluck('id')->toArray();
        return view('adminmodule::admins.edit', compact('admin', 'branches', 'roles', 'admin_branches'));
    }

    public function update(Request $request, $id)
    {
        $request->request->add(['id' => $id]);
        $is_active = $request->get('is_active');
        if (!$is_active) $request->request->add(['is_active' => 0]);
        return $this->adminService->update($request->all());
    }

    public function delete(Request $request)
    {
        return $this->adminService->delete($request->all());
    }

    public function show()
    {
        $admin = getAuthUser('admin');
        $branches = $this->branchService->all([])['data'];
        $admin_branches = $admin->branches->pluck('id')->toArray();

        return view('adminmodule::admins.profile', compact('branches', 'admin_branches'));
    }


    public function handleUpdateUserData(Request $request)
    {
        $id = getAuthUser('admin')->id;
        $request->request->add(['id' => $id]);
        return $this->adminService->updateInfo($request->all());
    }

    public function handleUpdateUserPassword(Request $request)
    {
        $id = getAuthUser('admin')->id;
        $request->request->add(['id' => $id]);
        return $this->adminService->updatePassword($request->all());
    }

    public function showLoginRegistryAdmin(Request $request, $id)
    {
        $id = Crypt::decrypt($id);
        $admin = $this->adminService->find($id)['data'] ?? null;
        if (!$admin) return back()->with('error', __('trans.not_found'));
        return view('adminmodule::admins.loginRegistry', compact('admin'));
    }
}
