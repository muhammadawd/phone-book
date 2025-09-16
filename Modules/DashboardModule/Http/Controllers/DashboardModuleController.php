<?php

namespace Modules\DashboardModule\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CommonModule\Services\Main\ContactService;
use Modules\DashboardModule\Services\Statistics\StatisticsService;

class DashboardModuleController extends Controller
{
    private $contactService;

    public function __construct()
    {
        $this->contactService = new ContactService();
    }

    public function index(Request $request)
    {
        return view('dashboardmodule::index');
    }

    public function indexContacts(Request $request)
    {
        $request_data = $request->all();
        $request_data['paginated'] = 1;
        $contacts = $this->contactService->all($request_data)['data'];
        return view('dashboardmodule::contacts.index', compact('contacts'));
    }

    public function createContacts(Request $request)
    {
        return view('dashboardmodule::contacts.create');
    }

    public function handleCreateContact(Request $request)
    {
        $request_data = $request->all();
        return $this->contactService->create($request_data);
    }

    public function editContacts(Request $request, $id)
    {
        $item = $this->contactService->find($id)['data'] ?? null;
        if (!$item) return back()->with('error', "not_found");
        return view('dashboardmodule::contacts.edit', compact('item'));
    }

    public function handleEditContact(Request $request, $id)
    {
        $request_data = $request->all();
        $request_data["id"] = $id;
        return $this->contactService->update($request_data);
    }

    public function deleteContact(Request $request)
    {
        $request_data = $request->all();
        return $this->contactService->delete($request_data);

    }

    public function swapLanguage($locale)
    {
        // available language in template array
        $availLocale = ['en' => 'en', 'ar' => 'ar'];
        // check for existing language
        if (array_key_exists($locale, $availLocale)) {
            session()->put('locale', $locale);
        }
        return redirect()->back();
    }
}
