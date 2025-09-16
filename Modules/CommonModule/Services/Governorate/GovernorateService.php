<?php


namespace Modules\CommonModule\Services\Governorate;


use Modules\CommonModule\Repositories\Governorate\GovernorateRepository;

class GovernorateService
{

    function getAllGovernorates(){
        $governorates = GovernorateRepository::getAllGovernorates();
        return return_msg(true,"Success",$governorates);
    }

    function getAllCities($governorate_id = null){
        $cities = GovernorateRepository::getAllCities($governorate_id);
        return return_msg(true,"Success",$cities);
    }
}
