<?php

namespace Modules\CommonModule\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CommonModule\Services\Main\MainService;

class CommonModuleController extends Controller
{
    private $mainService;

    public function __construct()
    {
        $this->mainService = new MainService();
    }

    function getLoggerData(Request $request)
    {
        $request->merge(['paginated' => 1, 'limit' => 20]);
        $request_data = $request->all();
        $loggers = $this->mainService->logger($request_data)['data'];
        $_loggers = $loggers->values()->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->format('Y-m-d');
        });
        return view('commonmodule::pages.loggers.index', compact('loggers', '_loggers'));
    }

    function getNotificationData(Request $request)
    {
        $admin_id = getAuthUser('admin')->id;
        $request->merge(['paginated' => 1, 'limit' => 50]);
        $request_data = $request->all();
        $notifications = $this->mainService->allNotification($request_data)['data']['items'] ?? [];
        $this->mainService->read($admin_id);
        return view('commonmodule::pages.notifications.index', compact('notifications'));
    }

    public function readNotification(Request $request)
    {
        $admin_id = getAuthUser('admin')->user()->id;
        return $this->mainService->read($admin_id);
    }
}
