<?php


namespace Modules\AdminModule\Services\Branch;


trait BranchServiceHelper
{
    protected function validationCreate($data){
        return validator($data,[
            'ar.title' => 'required',
            'vat' => '',
            'phone' => 'numeric|nullable',
            'fax' =>  'numeric|nullable',
            'zip' =>  'numeric|nullable',
            'email' =>  'email|nullable',
//            'city_id' => 'nullable|exists:cities,id',
            'organization_id' => 'required|exists:organizations,id',
        ]);
    }
    protected function validationUpdate($data){
        return validator($data,[
            'id' => 'required|exists:branches,id',
            'ar.title' => 'required',
            'vat' => '',
            'phone' => 'numeric|nullable',
            'fax' =>  'numeric|nullable',
            'zip' =>  'numeric|nullable',
            'email' =>  'email|nullable',
//            'city_id' => 'nullable|exists:cities,id',
            'organization_id' => 'required|exists:organizations,id',
        ]);
    }

}
