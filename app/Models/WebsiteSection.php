<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSection extends Model
{
    protected $fillable = ['business_id', 'section_type', 'title', 'content', 'version'];
    protected $casts = ['content' => 'array'];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}