<?php

use Carbon\CarbonPeriod;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Mail;
use Modules\CommonModule\Emails\MailSender;
use Modules\ConfigModule\Services\Config\ConfigService;
use Modules\ProductModule\Entities\Product;
use TNkemdilim\MoneyToWords\Converter;
use TNkemdilim\MoneyToWords\Languages as Language;

function return_msg(bool $status = false, string $msg = null, $data = null)
{
    return ['status' => $status, 'msg' => $msg, 'data' => $data];
}


function handleExceptionDD($exception)
{
//    dd($exception->getMessage());
    return null;
}

function getCaseCollection(&$builder, array $data)
{
    if ($data['paginated'] ?? null) {
        return $builder->paginate($data['limit'] ?? null);
    }
    return $builder->get();
}


function getAuthUser($guard)
{
    return auth($guard)->user();
}

function getCurrency($id)
{
    return \Modules\ConfigModule\Repositories\Currency\CurrencyRepository::find($id);
}


function formatNumberArEn($str)
{
    if (app()->getLocale() == "ar") {
        $western_arabic = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
        $eastern_arabic = array('٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩');

        $str = str_replace($western_arabic, $eastern_arabic, $str);
        return $str;
    }
    return $str;
}

function getCurrentBranch()
{
    $currentBranchId = session()->get('currentBranchId');
    $branches = getAuthUser('admin')->branches ?? [];
    if ($currentBranchId) {
        return [
            'id' => $currentBranchId,
            'title' => $branches->where('id', $currentBranchId)->first()->title ?? '',
        ];
    }
    return [
        'id' => null,
        'title' => null,
    ];
//    return [
//        'id' => $branches->first()->id ?? '',
//        'title' => $branches->first()->title ?? '',
//    ];
}


function getStaticData($type, $name = null)
{
    $data = [
        // admins types
        [
            'name' => 'admin',
            'title_ar' => 'مدير النظام',
            'title_en' => 'System Admin',
            'type' => 'admin_type',
        ],
        [
            'name' => 'user',
            'title_ar' => 'مستخدمين',
            'title_en' => 'Users',
            'type' => 'admin_type',
        ],
        // invoice_status types
        [
            'name' => 'SA',
            'title_ar' => 'المملكة العربية السعودية',
            'title_en' => 'Saudi Arabia',
            'type' => 'country_slug',
            'image'=>'saudi-arabia.svg',
        ],
        [
            'name' => 'EG',
            'title_ar' => 'مصر',
            'title_en' => 'Egypt',
            'type' => 'country_slug',
            'image'=>'egypt.svg',
        ],
    ];
    $data = collect($data);
    if ($name) {
        $data = $data->where('name', $name)->values();
    }

    return $data->where('type', $type)->transform(function ($item) {
        $item['title'] = $item['title_' . app()->getLocale()] ?? null;
        return $item;
    });
}

function notification(array $data)
{
    $notification = \Modules\CommonModule\Repositories\Notification\NotificationRepository::create($data);

    // Real Time Notification

}


function str_split_php4_utf8($str)
{
    // place each character of the string into and array
    $split = 1;
    $array = array();
    for ($i = 0; $i < strlen($str);) {
        $value = ord($str[$i]);
        if ($value > 127) {
            if ($value >= 192 && $value <= 223)
                $split = 2;
            elseif ($value >= 224 && $value <= 239)
                $split = 3;
            elseif ($value >= 240 && $value <= 247)
                $split = 4;
        } else {
            $split = 1;
        }
        $key = NULL;
        for ($j = 0; $j < $split; $j++, $i++) {
            $key .= $str[$i];
        }
        array_push($array, $key);
    }
    return $array;
}

function custom_paginate($collection, $limit = 20)
{
    $currentPage = LengthAwarePaginator::resolveCurrentPage();
    $itemCollection = collect($collection);
    $perPage = $limit;
    $currentPageItems = $itemCollection->slice(($currentPage * $perPage) - $perPage, $perPage)->values();
    $collection = new LengthAwarePaginator($currentPageItems, count($itemCollection), $perPage);
    $collection->setPath(request()->url());

    return $collection;
}

function getMonthsBetween($start_date, $end_date)
{

    $items = CarbonPeriod::create($start_date, '1 month', $end_date);
    $months = [];
    foreach ($items as $month) {
        $months[] = $month->month;
    }
    return $months;
}

function getMonthes($order = null)
{
    $data = collect([
        ['order' => 1, 'title_ar' => 'يناير', 'title_en' => 'Jan'],
        ['order' => 2, 'title_ar' => 'فبراير', 'title_en' => 'Feb'],
        ['order' => 3, 'title_ar' => 'مارس', 'title_en' => 'Mar'],
        ['order' => 4, 'title_ar' => 'ابريل', 'title_en' => 'Apr'],
        ['order' => 5, 'title_ar' => 'مايو', 'title_en' => 'May'],
        ['order' => 6, 'title_ar' => 'يونيو', 'title_en' => 'June'],
        ['order' => 7, 'title_ar' => 'يوليو', 'title_en' => 'July'],
        ['order' => 8, 'title_ar' => 'اغسطس', 'title_en' => 'Aug'],
        ['order' => 9, 'title_ar' => 'سبتمبر', 'title_en' => 'Sep'],
        ['order' => 10, 'title_ar' => 'اكتوبر', 'title_en' => 'Oct'],
        ['order' => 11, 'title_ar' => 'نوفمبر', 'title_en' => 'Nov'],
        ['order' => 12, 'title_ar' => 'ديسمبر', 'title_en' => 'Des'],
    ]);
    if ($order) {
        $data = $data->where('order', $order)->values();
    }
    $data = $data->transform(function ($item) {
        $item['title'] = $item['title_' . app()->getLocale()] ?? null;
        return $item;
    });
    return $data->first();
}

function getConfigByName($name)
{
    return (new ConfigService())->getConfigValues()['data'][$name] ?? null;
}


function send_email($data)
{
    try {
        Mail::to($data['to'])
            ->send(new MailSender($data['content'], $data['template'], $data['subject']));
    } catch (\Exception $exception) {
//        dd($exception->getMessage());
    }
}
