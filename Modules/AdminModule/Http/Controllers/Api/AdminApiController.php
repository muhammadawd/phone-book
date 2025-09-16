<?php


namespace Modules\AdminModule\Http\Controllers\Api;


use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminModule\Services\Admin\AdminService;
use Modules\AdminModule\Services\Branch\BranchService;

class AdminApiController extends Controller
{
    protected $adminService;

    public function __construct()
    {
        $this->adminService = new AdminService();
    }

    public function index(Request $request)
    {
        return response()->json($this->adminService->all($request->all()));
    }

    public function create(Request $request)
    {
        return response()->json($this->adminService->create($request->all()));
    }
    public function update(Request $request)
    {
        return response()->json($this->adminService->update($request->all()));
    }
    public function find($id)
    {
        return response()->json($this->adminService->find($id));
    }
    public function delete(Request $request)
    {
        return response()->json($this->adminService->delete($request->all()));
    }

}
