<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Whychooseus extends Model
{
    protected $table = 'whychooseuses';

    protected $fillable = [
        'title',
        'subtitle',
        'icon',
        'content',
        'status'
    ];
}
