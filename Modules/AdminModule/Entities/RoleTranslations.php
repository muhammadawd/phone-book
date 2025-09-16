<?php

namespace Modules\AdminModule\Entities;

use GeneaLabs\LaravelModelCaching\CachedModel;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class RoleTranslations extends CachedModel
{

     use LogsActivity;

    protected static $logName = 'RoleTranslations';

    protected static $logAttributes = ['title'];

    protected static $logOnlyDirty = true;


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(self::$logName)
            ->logOnly(self::$logAttributes)
            ->logOnlyDirty();
    }
    protected $fillable = ['title','locale'];


}
