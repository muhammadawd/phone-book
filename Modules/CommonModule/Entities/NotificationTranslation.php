<?php

namespace Modules\CommonModule\Entities;

use Illuminate\Database\Eloquent\Model;

class NotificationTranslation extends Model
{

    protected $fillable = ['title','locale','description','notification_id'];



}
