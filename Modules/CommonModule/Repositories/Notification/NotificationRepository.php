<?php


namespace Modules\CommonModule\Repositories\Notification;


use Modules\CommonModule\Entities\Notification;

class NotificationRepository
{

    public static function all(array $data){
        $notifications = Notification::query()->latest()->withCount(['admins' => function($item)use($data){
            return $item->where(
                'admin_notification.admin_id',$data['admin_id'] ?? null
            );
        }]);
        return getCaseCollection($notifications,$data);
    }
    public static function getUnreadCount(array $data){
        return  Notification::whereDoesntHave('admins',function ($item)use($data){
           return $item->where(
               'admin_notification.admin_id',$data['admin_id']
           );
        })->count();
    }
    public static function read($admin_id){
        $items =  Notification::whereDoesntHave('admins',function ($item)use($admin_id){
            return $item->where(
                'admin_notification.admin_id',$admin_id
            );
        })->get();
        foreach ($items as $item){
            $item->admins()->attach($admin_id);
        }
        return true;
    }

    public static function create(array $data){
        return Notification::create($data);
    }

}
