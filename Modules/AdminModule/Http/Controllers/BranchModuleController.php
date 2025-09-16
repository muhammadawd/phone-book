<?php

namespace Modules\AdminModule\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Crypt;
use Modules\AdminModule\Services\Branch\BranchService;
use Modules\AdminModule\Services\Organization\OrganizationService;
use Modules\CommonModule\Services\Governorate\GovernorateService;
use Modules\LanguageModule\Services\LanguageService;

class BranchModuleController extends Controller
{
    protected $branchService;
    protected $governorateService;
    protected $languageService;

    public function __construct()
    {
        $this->branchService = new BranchService();
        $this->languageService = new LanguageService();
        $this->governorateService = new GovernorateService();
    }

    public function index(Request $request)
    {
        $request_data = $request->all();
        $admin = getAuthUser('admin');
        if ($admin->type == 'user') $request_data['organization_id'] = $admin->organization_id;
        $request_data['paginated'] = 1;
        $branches = $this->branchService->all($request_data)['data'];
        return view('adminmodule::branches.index', compact('branches'));
    }

    public function create(Request $request)
    {
        $governorates = $this->governorateService->getAllGovernorates()['data'];
        $request_data = $request->all();
        return view('adminmodule::branches.create', compact('governorates'));
    }

    public function store(Request $request)
    {
        return $this->branchService->create($request->all());
    }

    public function show()
    {
        return view('adminmodule::branches.profile');
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $admin = getAuthUser('admin');
        $governorates = $this->governorateService->getAllGovernorates()['data'];
        $governorate_id = $branch->city->governorate_id ?? '';
        $cities = $this->governorateService->getAllCities($governorate_id)['data'];
        $branch = $this->branchService->find($id)['data'] ?? null;
        if (!$branch) return back()->with('error', __('trans.not_found'));
        return view('adminmodule::branches.edit', compact('governorates', 'cities', 'branch'));
    }

    public function update(Request $request, $id)
    {
        $request->request->add(['id' => $id]);
        return $this->branchService->update($request->all());
    }

    public function delete(Request $request)
    {
        return $this->branchService->delete($request->all());
    }

    public function setBranch(Request $request, $branch_id = null)
    {
        session()->put('currentBranchId', $branch_id);
        return back()->with('info', __('trans.branch_changed'));
    }
}
