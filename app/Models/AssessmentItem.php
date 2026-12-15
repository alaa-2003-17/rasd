<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentItem extends Model
{
    protected $fillable = [
        'assessment_id',
        'structural_category',
        'damage_level',
    ];
}
