<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Governorate extends Model
{
    protected $fillable = ['governorate_name'];

    public function neighborhoods()
    {
        return $this->hasMany(Neighborhood::class);
    }
}
