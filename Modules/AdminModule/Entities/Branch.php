<?php

namespace Modules\AdminModule\Entities;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use GeneaLabs\LaravelModelCaching\CachedModel;
use Illuminate\Database\Eloquent\Model;
use Modules\AdminModule\Entities\Traits\BranchTrait;
use Modules\CommonModule\Entities\City;
use Modules\TransactionModule\Entities\Safe;
use Modules\TransactionModule\Entities\Transaction;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;


class Branch extends Model implements TranslatableContract
{
    use Translatable, BranchTrait, LogsActivity;


    protected static $logName = 'Branch';

    protected static $logAttributes = ['vat', 'phone', 'fax', 'zip', 'address', 'organization_id', 'email'];

    protected static $logOnlyDirty = true;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName(self::$logName)
            ->logOnly(self::$logAttributes)
            ->logOnlyDirty();
    }


    public $translatedAttributes = ['title'];
    protected $fillable = ['vat', 'phone', 'fax', 'zip', 'address', 'email', 'city_id', 'is_main'];
    public $translationModel = BranchTranslation::class;

    protected $with = ['translations'];

    public function roles()
    {
        return $this->hasMany(Role::class, 'branch_id');
    }

    public function admins()
    {
        return $this->belongsToMany(Admin::class, 'admin_branch', 'branch_id', 'admin_id');
    }

}
