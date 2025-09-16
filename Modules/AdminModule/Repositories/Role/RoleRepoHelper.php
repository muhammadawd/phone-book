<?php


namespace Modules\AdminModule\Repositories\Role;


trait RoleRepoHelper
{

    public function  filter(&$collection,$data)
    {
        if (isset($data['query'])) {
            $collection->where(function ($i) use ($data) {
                $query = $data['query'];
                $i->whereTranslationLike('title', "%{$query}%");
            });
        }
        if ($data['branch_id'] ?? null){
            $collection->where('branch_id',$data['branch_id'] ?? null);
        }

    }

}
