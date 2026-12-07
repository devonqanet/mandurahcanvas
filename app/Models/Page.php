<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'page_name',
        'slug',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'canonical_url',
        'meta_image',
        'status',
    ];
}
