<?php

namespace Modules\CommonModule\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\CommonModule\Traits\PathHelper;

class File extends Model
{
    use PathHelper;

    protected $fillable = [
        'fileable_id',
        'fileable_type',
        'name',
        'mime_type',
        'extension',
        'size',
    ];

    protected $appends = ['name_path'];

}
