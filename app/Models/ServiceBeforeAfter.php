<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceBeforeAfter extends Model
{
    protected $fillable = [
        'service_id',
        'before_image',
        'after_image',
        'title',
        'sort_order',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}