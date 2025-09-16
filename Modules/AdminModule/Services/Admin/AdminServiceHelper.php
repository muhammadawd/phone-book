<?php


namespace Modules\AdminModule\Services\Admin;


trait AdminServiceHelper
{

    function validationActiveTrigger($data)
    {
        return validator($data, [
            'id' => 'required|exists:admins,id',
        ]);
    }

    function validationLogin($data)
    {
        return validator($data, [
            'username' => 'required',
            'password' => 'required|min:6',
        ]);
    }

    function validationUpdatePassword($data)
    {
        return validator($data, [
            'old_password' => 'required|min:6',
            'password' => 'required|min:6|confirmed',
        ]);
    }

    function validationCreate($data)
    {
        return validator($data, [
            'name' => 'required',
            'username' => 'required|alpha_num|unique:admins,username',
            'email' => 'required|unique:admins,email',
            'password' => 'required|min:6|confirmed',
            'organization_id' => 'required_if:type,user',
            'branch_ids' => 'required_if:type,user|array',
            'branch_ids.*' => 'required_if:type,user|exists:branches,id',
            'image' => 'nullable|image',
            'phone' => 'required|string|min:8|max:13',
            'role_id' => 'required|exists:roles,id',
            'type' => 'required|in:admin,user',

//            'account_information' => 'required',
//            'basic_information' => 'required',
//            'contact_information' => 'required',
//            'account_subscription' => 'required',
//            'documentation' => 'required',
//            'client_name' => 'required',
//            'industry' => 'required',
//            'client_type' => 'required',
//            'business_address' => 'required',
//            'position' => 'required',
//            'register_date' => 'required',
//            'subscription_status' => 'required',
//            'trail_expiration_date' => 'required_if:subscription_status,trail',
//            'payment_method' => 'required',
//            'subscription_plans' => 'required',
//            'next_billing_date' => 'required',
//            'invoice_status' => 'required',
//            'signed_contract' => 'required',
        ]);
    }

    function validationUpdate($data)
    {
        return validator($data, [
            'id' => 'required|exists:admins,id',
            'name' => 'required',
            'username' => 'required|unique:admins,username,' . $data['id'],
            'email' => 'required|unique:admins,email,' . $data['id'],
            'password' => 'nullable|min:6|confirmed',
            'organization_id' => 'required_if:type,user',
            'branch_ids' => 'required_if:type,user|array',
            'branch_ids.*' => 'required_if:type,user|exists:branches,id',
            'image' => 'nullable|image',
            'phone' => 'required|string|min:8|max:13',
            'role_id' => 'required|exists:roles,id',
            'type' => 'required|in:admin,user',

//            'account_information' => 'required',
//            'basic_information' => 'required',
//            'contact_information' => 'required',
//            'account_subscription' => 'required',
//            'documentation' => 'required',
//            'client_name' => 'required',
//            'industry' => 'required',
//            'client_type' => 'required',
//            'business_address' => 'required',
//            'position' => 'required',
//            'register_date' => 'required',
//            'subscription_status' => 'required',
//            'trail_expiration_date' => 'required_if:subscription_status,trail',
//            'payment_method' => 'required',
//            'subscription_plans' => 'required',
//            'next_billing_date' => 'required',
//            'invoice_status' => 'required',
//            'signed_contract' => 'required',
        ]);
    }

    function validationUpdateInfo($data)
    {
        return validator($data, [
            'id' => 'required|exists:admins,id',
            'name' => 'required',
            'username' => 'required|unique:admins,username,' . $data['id'],
            'email' => 'required|unique:admins,email,' . $data['id'],
            'image' => 'nullable|image',
            'phone' => 'required|string|min:8|max:13',
        ]);
    }
}
