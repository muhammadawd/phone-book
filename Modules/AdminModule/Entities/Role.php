<?php

namespace Modules\AdminModule\Entities;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use GeneaLabs\LaravelModelCaching\CachedModel;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Role extends CachedModel implements TranslatableContract
{
    use Translatable, LogsActivity;

    protected $cacheCooldownSeconds = 300;

    protected static $logName = 'Role';

    protected static $logAttributes = ['branch.title'];

    protected static $logOnlyDirty = true;

    public $translatedAttributes = ['title'];
    protected $fillable = ['branch_id'];
    public $translationModel = RoleTranslations::class;

    protected $with = ['translations'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(self::$logName)
            ->logOnly(self::$logAttributes)
            ->logOnlyDirty();
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission', 'role_id', 'permission_id');
    }

    public function admins()
    {
        return $this->hasMany(Admin::class, 'role_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

}
