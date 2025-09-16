<?php

namespace Modules\CommonModule\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiLangMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->header('lang') || $request->get('lang')){
            $lang = $request->header('lang',$request->get('lang'));
            app()->setLocale($lang);
        }

        return $next($request);
    }
}
