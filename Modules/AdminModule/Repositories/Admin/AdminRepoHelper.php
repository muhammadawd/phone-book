<?php


namespace Modules\AdminModule\Repositories\Admin;


trait AdminRepoHelper
{
    function filter(&$collections, $data)
    {
        if (isset($data['query'])) {
            $collections->where(function ($i) use ($data) {
                $query = $data['query'];
                $i->where('name', 'like', "%$query%")
                    ->orwhere('phone', 'like', "%$query%")
                    ->orwhere('username', 'like', "%$query%");
            });
        }
        if (isset($data['is_active'])) {
            $collections->where('is_active', $data['is_active']);
        }
        if (isset($data['type'])) {
            $collections->where('type', $data['type']);
        }
        if (isset($data['organization_id'])) {
            $collections->where('organization_id', $data['organization_id']);
        }
    }
}
