<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{

    protected $fillable = [
        'id',
        'rep',
        'Weight',
        'exercise_id',
    ];

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}
