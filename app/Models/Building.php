<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    protected $fillable = [
        'building_name',
        'building_number',
        'number_of_floors',
        'detailed_address',
        'engineer_id',
        'neighborhood_id',
    ];

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function assessment()
    {
        return $this->hasOne(Assessment::class);
    }
}
