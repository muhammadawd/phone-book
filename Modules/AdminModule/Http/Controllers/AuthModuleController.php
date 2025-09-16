<?php

namespace Modules\AdminModule\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminModule\Services\Admin\AdminService;

class AuthModuleController extends Controller
{
    protected $adminService;

    public function __construct()
    {
        $this->adminService = new AdminService();
    }

    public function index()
    {
        return view('adminmodule::auth.login');
    }

    public function handleLoginAdmin(Request $request)
    {
        $request_data = $request->all();
        $response = $this->adminService->login($request_data);
        if (!$response['status']) {
            return back()->withErrors($response['data']['validation_errors'] ?? [])->withInput();
        }
        $user = getAuthUser('admin');
        return redirect()->route('getDashboardHome');//->with('success', __('trans.login_welcome') . ' ' . $user->name);
    }

    public function handleLogoutAdmin(Request $request)
    {
        auth('admin')->logout();
        return redirect()->route('getLoginAdmin');
    }

}
