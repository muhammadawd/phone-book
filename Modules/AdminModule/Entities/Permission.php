<?php

namespace Modules\AdminModule\Entities;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use GeneaLabs\LaravelModelCaching\CachedModel;
use Illuminate\Database\Eloquent\Model;

class Permission extends CachedModel implements TranslatableContract
{
    use Translatable;

    protected $cacheCooldownSeconds = 300;

    public $translatedAttributes = ['for','title'];
    protected $fillable = ['name'];
    public $translationModel = PermissionTranslation::class;

    protected $with = ['translations'];


}
