<?php


namespace Modules\AdminModule\Services\Role;


trait RoleServiceHelper
{

    protected function validationCreate($data){
        return validator($data,[
            'ar.title' => 'required',
//            'branch_id' => 'required|exists:branches,id',
            'permission_ids' => 'nullable|array',
        ]);
    }

    protected function validationUpdate($data){
        return validator($data,[
            'ar.title' => 'required',
//            'branch_id' => 'required|exists:branches,id',
            'id' => 'required|exists:roles,id',
            'permission_ids' => 'nullable|array',

        ]);
    }
}
