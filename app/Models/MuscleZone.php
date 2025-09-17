<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MuscleZone extends Model
{
    protected $fillable = [
        'id',
        'name',
        'muscle_id'
    ];

    public function muscle()
    {
        return $this->belongsTo(Muscle::class);
    }

    public function exercise()
    {
        return $this->hasMany(Exercise::class);
    }
    
}
