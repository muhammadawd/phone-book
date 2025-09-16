<?php


namespace Modules\CommonModule\Http\Controllers\Api;


use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CommonModule\Services\Governorate\GovernorateService;
use Modules\CommonModule\Services\Main\MainService;

class CommonApiController extends Controller
{
    protected $governorateService,$mainService;
    public function __construct(GovernorateService $governorateService,MainService $mainService)
    {
        $this->governorateService = $governorateService;
        $this->mainService = $mainService;
    }

    function getAllGovernorates(Request $request){
        return response()->json($this->governorateService->getAllGovernorates());
    }
    function getAllCities(Request $request){
        return response()->json($this->governorateService->getAllCities($request->governorate_id));
    }

    function updateFile(Request $request){
        return response()->json($this->mainService->updateFile($request->all()));
    }
    function logger(Request $request){
        return response()->json($this->mainService->logger($request->all()));
    }

}
