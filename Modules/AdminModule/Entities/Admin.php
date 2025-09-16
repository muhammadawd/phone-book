<?php

namespace Modules\AdminModule\Entities;

use GeneaLabs\LaravelModelCaching\Traits\Cachable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Modules\CommonModule\Traits\PathHelper;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Yadahan\AuthenticationLog\AuthenticationLogable;

class Admin extends Authenticatable
{
    use Notifiable, PathHelper, Cachable, AuthenticationLogable, LogsActivity;


    protected static $logName = 'Admin';

    protected static $logAttributes = ['name', 'phone', 'email',
        'username', 'fax', 'is_active', 'role.title'
    ];

    protected static $logOnlyDirty = true;


    protected $fillable = ['name', 'phone', 'email', 'username', 'fax',
        'password', 'remember_token', 'image', 'is_active', 'is_main',
        'role_id', 'type'
    ];


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(self::$logName)
            ->logOnly(self::$logAttributes)
            ->logOnlyDirty();
    }

    protected $hidden = ['password', 'remember_token'];

    protected $appends = ['image_path'];

    /**
     * The Authentication Log notifications delivery channels.
     *
     * @return array
     */
    public function notifyAuthenticationLogVia()
    {
        return [];
    }

    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'admin_branch', 'admin_id', 'branch_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function hasAccess($permission)
    {
//        return in_array($permission, session()->get('permissions') ?? []);
        return $this->role()->whereHas('permissions', function ($item) use ($permission) {
            return $item->where('name', $permission);
        })->count();
    }


}
