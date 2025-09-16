<?php


namespace Modules\LanguageModule\Http\Controllers\Api;


use Illuminate\Routing\Controller;
use Modules\LanguageModule\Services\LanguageService;

class LanguageApiController extends Controller
{
    protected $languageService;

    public function __construct(LanguageService $languageService)
    {
        $this->languageService = $languageService;
    }

    public function index()
    {
        return $this->languageService->all();
    }

}
