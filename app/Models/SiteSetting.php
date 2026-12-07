<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'company_name',
        'header_logo',
        'footer_logo',
        'footer_content',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postcode',
        'country',
        'phone',
        'email',
        'website',
        'booking_url',
        'certificate_image',
        'facebook_url',
        'instagram_url',
        'google_map_url',
        'contact_heading',
        'contact_description',
        'contact_banner',
    ];

    public static function current()
    {
        return static::firstOrCreate([]);
    }

    public function getFullAddressAttribute(): string
    {
        return implode(', ', array_filter([
            $this->address_line_1,
            $this->address_line_2,
            $this->city,
            $this->state,
            $this->postcode,
            $this->country,
        ]));
    }
}