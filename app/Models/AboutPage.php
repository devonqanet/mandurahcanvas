<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $fillable = [
        'banner_image',
        'banner_title',
        'banner_description',
        'phone',
        'phone_display',
        'quote_url',
        'quote_button_text',
        'welcome_image',
        'established_year',
        'welcome_subtitle',
        'welcome_heading',
        'welcome_paragraphs',
        'custom_image',
        'custom_small_image',
        'custom_subtitle',
        'custom_heading',
        'custom_description',
        'custom_bullet_points',
        'custom_link_text',
        'custom_link_url',
        'why_subtitle',
        'why_heading',
        'why_description',
        'meta_title',
        'meta_description',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'welcome_paragraphs' => 'array',
            'custom_bullet_points' => 'array',
            'is_published' => 'boolean',
        ];
    }
}