<?php

namespace Modules\CommonModule\Entities;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;
use Modules\AdminModule\Entities\Admin;

class Notification extends Model implements TranslatableContract
{
    use Translatable;

    public $translatedAttributes = ['title','description'];

    protected $fillable = ['type'];

    protected $with = ['translations'];

    public $translationModel = NotificationTranslation::class;

    public function admins(){
        return $this->belongsToMany(Admin::class,'admin_notification','notification_id','admin_id');
    }

}
