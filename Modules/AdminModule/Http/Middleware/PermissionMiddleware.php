<?php

namespace Modules\AdminModule\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermissionMiddleware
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
        if (auth('admin')->check()){
            $role_id = auth('admin')->user()->role_id;
            $permissions = DB::table('role_permission')
                ->join('permissions','role_permission.permission_id','permissions.id')
                ->select('permissions.name')
                ->where('role_permission.role_id',$role_id)
                ->get()
                ->pluck('name')->toArray();
//            $permissions = auth('admin')->user()->role->permissions->pluck('name')->toArray();
            session()->put('permissions',$permissions);
        }

        return $next($request);
    }
}
