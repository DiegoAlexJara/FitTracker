<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    
    protected $fillable = [
        'id',
        'name',
        'set',
    ];

    public function muscleZone()
    {
        return $this->hasMany(MuscleZone::class);
    }

    public function workout()
    {
        return $this->hasMany(Workout::class);
    }

    public function routine()
    {
        return $this->hasMany(Routine::class);
    }

}
