<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $fillable = [
        'building_id',
        'engineer_id',
        'supervisor_id',
        'assessment_date',
        'damage_indicator',
        'status',
        'submitted_at',
        'reviewed_at',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function engineer()
    {
        return $this->belongsTo(User::class, 'engineer_id');
    }

    public function items()
    {
        return $this->hasMany(AssessmentItem::class);
    }

    public function comments()
    {
        return $this->hasMany(ReviewComment::class);
    }
}
