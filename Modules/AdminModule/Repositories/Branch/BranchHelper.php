<?php


namespace Modules\AdminModule\Repositories\Branch;


trait BranchHelper
{

    function filter(&$collections,$data)
    {
        if (isset($data['query'])) {
            $collections->where(function ($i) use ($data) {
                $query = $data['query'];
                $i->whereTranslationLike('title', "%{$query}%")
                ->orwhere('phone', 'like', "%$query%");
            });
        }
        if (isset($data['is_main'])){
            $collections->where('is_main',$data['is_main']);
        }
        if ($data['organization_id'] ?? null) {
            $collections->where('organization_id', $data['organization_id']);
        }
    }

}
