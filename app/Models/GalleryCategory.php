<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryCategory extends Model
{
    protected $table = 'gallery_categories';

    protected $fillable = [
        'name',
        'slug',
        'status'
    ];

    public function images()
    {
        return $this->hasMany(GalleryImage::class, 'category_id');
    }
}
