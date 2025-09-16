<?php

namespace Modules\LanguageModule\Entities;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

class Language extends Model implements TranslatableContract
{
    use Translatable;

    public $translatedAttributes = ['title'];
    protected $fillable = ['native','locale','active'];
    public $translationModel = LanguageTranslation::class;

    public function scopeActive($query) {
        return $query->where('active', 1);
    }
}
