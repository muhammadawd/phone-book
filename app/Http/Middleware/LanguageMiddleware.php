<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\View;
use Modules\CommonModule\Services\Main\MainService;
use Illuminate\Support\Str;

class LanguageMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $lang =  session()->get('locale') ?? app()->getLocale();
        app()->setLocale($lang);
        session(['locale', $lang]);

        // Set Session Location Slug
        if ($request->slug) session()->put('current_location_slug', $request->slug);

        return $next($request);
    }
}
