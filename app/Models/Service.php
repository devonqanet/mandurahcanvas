<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'service_area_id',
        'title',
        'slug',
        'icon',
        'meta_title',
        'meta_description',
        'banner_image',
        'banner_subtitle',
        'heading',
        'description',
        'show_gallery',
        'show_faq',
        'show_before_after',
        'show_related',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'show_gallery' => 'boolean',
            'show_faq' => 'boolean',
            'show_before_after' => 'boolean',
            'show_related' => 'boolean',
        ];
    }

    public function serviceArea()
    {
        return $this->belongsTo(Servicearea::class, 'service_area_id');
    }

    public function images()
    {
        return $this->hasMany(ServiceImage::class)
            ->orderBy('sort_order');
    }

    public function faqs()
    {
        return $this->hasMany(ServiceFaq::class)
            ->orderBy('sort_order');
    }

    public function beforeAfters()
    {
        return $this->hasMany(ServiceBeforeAfter::class)
            ->orderBy('sort_order');
    }

    /**
     * Front-end URL:
     *   with an area    → /services/{area-slug}/{service-slug}
     *   without an area → /services/{service-slug}
     */
    public function getUrlAttribute(): string
    {
        if ($this->serviceArea) {
            return route('servicedetailpage', [$this->serviceArea->slug, $this->slug]);
        }

        return route('serviceareadetailpage', $this->slug);
    }
}
