<?php


namespace Modules\CommonModule\Repositories\Governorate;


use Modules\CommonModule\Entities\City;
use Modules\CommonModule\Entities\Governorate;

class GovernorateRepository
{

    public static function getAllGovernorates()
    {
        return [];
    }

    public static function getAllCities($governorate_id)
    {
        return [];
        $cities = City::query();
        !$governorate_id ? :$cities = $cities->where('governorate_id',$governorate_id) ;
        return $cities->get();
    }

}
