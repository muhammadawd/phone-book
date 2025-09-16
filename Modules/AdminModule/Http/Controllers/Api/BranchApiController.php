<?php


namespace Modules\AdminModule\Http\Controllers\Api;


use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminModule\Services\Branch\BranchService;

class BranchApiController extends Controller
{
    protected $branchService;

    public function __construct()
    {
        $this->branchService = new BranchService();
    }

    public function index(Request $request)
    {
        return response()->json($this->branchService->all([]));
    }

    public function create(Request $request)
    {
        return response()->json($this->branchService->create($request->all()));
    }
    public function update(Request $request)
    {
        return response()->json($this->branchService->update($request->all()));
    }
    public function find($id)
    {
        return response()->json($this->branchService->find($id));
    }
    public function delete(Request $request)
    {
        return response()->json($this->branchService->delete($request->all()));
    }

}
