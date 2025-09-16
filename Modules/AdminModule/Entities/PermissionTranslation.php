<?php

namespace Modules\AdminModule\Entities;

use GeneaLabs\LaravelModelCaching\CachedModel;
use Illuminate\Database\Eloquent\Model;

class PermissionTranslation extends CachedModel
{

    protected $fillable = ['for','title'];

}
