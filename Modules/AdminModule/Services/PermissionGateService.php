<?php


namespace Modules\AdminModule\Services;


use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Modules\AdminModule\Entities\Permission;

class PermissionGateService
{

    public static function Create(){
        if (!Schema::hasTable('permissions'))return;

        $permissions = Permission::with(['translations'])->select('name')->get()->pluck('name')->toArray();
        foreach ($permissions as $permission){
            Gate::define($permission,function ()use($permission){
                $admin = auth('admin')->user();
                if ($admin){
                    return $admin->hasAccess($permission);
                }
                return true;
            });
        }
    }

}
