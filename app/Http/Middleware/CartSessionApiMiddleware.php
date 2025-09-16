<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\View;
use Modules\CommonModule\Entities\Blog;
use Modules\CommonModule\Services\External\ApiService;

class CartSessionApiMiddleware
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

        $cart = (new ApiService())->getCart([]);
        View::share('shared_cart_products_count', count($cart['data']['data']['cart_items'] ?? []));
        View::share('shared_cart_items', $cart['data']['data']['cart_items'] ?? []);
        View::share('shared_final_total', $cart['data']['data']['final_total'] ?? 0);
        View::share('shared_contract_min_order_price', $cart['data']['data']['contract_min_order_price'] ?? 0);

        $settings = session()->get('setting_session');
//        if (!$settings) {
        $settings_response = (new ApiService())->getStoreSettings([])['data']['data'];
        session()->put('setting_session', $settings_response);
        $settings = session()->get('setting_session');
//        }
//        dd($settings);
        foreach ($settings ?? [] as $k => $st) {
            View::share('shared_' . $k, $st);
        }
        return $next($request);
    }
}
