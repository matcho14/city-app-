<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = ['store_id', 'title', 'description', 'discount_percentage', 'expires_at'];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
