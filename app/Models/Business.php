<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = ['name', 'city', 'slug', 'google_business_url', 'social_links', 'status'];
    protected $casts = ['social_links' => 'array'];

    public function sources()
    {
        return $this->hasMany(Source::class);
    }

    public function websiteSections()
    {
        return $this->hasMany(WebsiteSection::class);
    }

    public function conflicts()
    {
        return $this->hasMany(Conflict::class);
    }
}