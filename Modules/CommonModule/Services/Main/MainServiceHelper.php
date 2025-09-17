<?php


namespace Modules\CommonModule\Services\Main;


trait MainServiceHelper
{
    protected function validationCreate(&$data)
    {

        return validator($data,[
            'id' => 'required|exists:files,id',
            'file' => 'required',
        ]);
    }
    protected function validationCreateContact(&$data)
    {
        return validator($data,[
            'name' => 'required',
            'phone' => 'required|numeric',
            'country_slug' => 'required',
        ]);
    }

    protected function validationCreateBulkContact(&$data)
    {
        return validator($data,[
            'file' => 'required|mimes:csv|max:2048',
            'country_slug' => 'required',
        ]);
    }

    protected function validationUpdateContact(&$data)
    {
        return validator($data,[
            'id' => 'required|exists:contacts,id',
            'name' => 'required',
            'phone' => 'required|numeric',
            'country_slug' => 'required',
        ]);
    }

}
