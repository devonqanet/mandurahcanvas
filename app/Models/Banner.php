<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'banners';

    protected $fillable = [
        'title',
        'description',
        'image',
        'button_text_one',
        'button_url_one',
        'button_text_two',
        'button_url_two',
        'sort_order',
        'status',
        'start_date',
        'end_date'
    ];
}
