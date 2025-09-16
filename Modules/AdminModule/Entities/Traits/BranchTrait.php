<?php


namespace Modules\AdminModule\Entities\Traits;


trait BranchTrait
{

    public function isAvailableForDelete()
    {
        if (
            $this->admins()->count() ||
            $this->roles()->count() ||
            ($this->is_main == 1)
        )return false;

        return true;

    }

}
