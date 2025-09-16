<?php

namespace Modules\CommonModule\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\CommonModule\Traits\PathHelper;

class Contacts extends Model
{
    use PathHelper;

    protected $table = "contacts";

    protected $fillable = [
        'name',
        'phone',
        'address',
        'job',
        'country_slug',
    ];

}
