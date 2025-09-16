<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\View;
use Modules\CommonModule\Services\Main\MainService;
use Modules\ConfigModule\Services\Config\ConfigService;

class AuthSessionApiMiddleware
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

        if (!getAuthApi()) {
            $redirect = $request->route()->getName();
            // redirect login
            return redirect()->route('getLandingHome', ['lang' => 'ar', 'redirect' => $redirect])->with('error', __('trans.need_login'));
        }
        return $next($request);
    }
}
