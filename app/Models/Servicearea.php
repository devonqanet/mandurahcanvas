<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicearea extends Model
{
    protected $table = 'serviceareas';

    protected $fillable = [
        'title',
        'slug',
        'meta_title',
        'meta_description',
        'banner_image',
        'banner_subtitle',
        'heading',
        'description',
        'area_image',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'service_area_id')
            ->orderBy('sort_order');
    }

    /** Front-end URL: /services/{area-slug} */
    public function getUrlAttribute(): string
    {
        return route('serviceareadetailpage', $this->slug);
    }
}
