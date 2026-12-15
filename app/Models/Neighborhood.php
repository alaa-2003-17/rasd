<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Neighborhood extends Model
{
    protected $fillable = ['neighborhood_name', 'governorate_id'];

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }
}
