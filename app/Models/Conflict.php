<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conflict extends Model
{
    protected $fillable = ['business_id', 'field', 'value_a', 'value_b', 'source_a', 'source_b', 'resolved_value', 'status'];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}