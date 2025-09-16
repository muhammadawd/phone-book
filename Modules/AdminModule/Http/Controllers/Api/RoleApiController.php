<?php


namespace Modules\AdminModule\Http\Controllers\Api;


use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminModule\Services\Role\RoleService;

class RoleApiController extends Controller
{
    protected $roleService;

    public function __construct()
    {
        $this->roleService = new RoleService();
    }

    public function index(Request $request)
    {
        return response()->json($this->roleService->all());
    }

    public function create(Request $request)
    {
        return response()->json($this->roleService->create($request->all()));
    }
    public function update(Request $request)
    {
        return response()->json($this->roleService->update($request->all()));
    }
    public function find($id)
    {
        return response()->json($this->roleService->find($id));
    }
    public function delete(Request $request)
    {
        return response()->json($this->roleService->delete($request->all()));
    }
    public function permissions(Request $request)
    {
        return response()->json($this->roleService->allPermissions());
    }

}
