<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homewelcome extends Model
{
    protected $table = 'homewelcomes';

    protected $fillable = [
        'image',
        'imagecontent',
        'maincontent',
        'button_text_one',
        'button_url_one',
        'button_text_two',
        'button_url_two',
        'status'
    ];
}
