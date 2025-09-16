<?php

namespace Modules\LanguageModule\Entities;

use Illuminate\Database\Eloquent\Model;

class LanguageTranslation extends Model
{
    public $timestamps = false;
    protected $fillable = ['title'];
}
