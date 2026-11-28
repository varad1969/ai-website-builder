<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Source extends Model
{
    protected $fillable = ['business_id', 'type', 'url', 'path', 'extracted_text', 'status'];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}