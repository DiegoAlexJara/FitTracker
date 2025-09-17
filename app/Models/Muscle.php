<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Muscle extends Model
{

    protected $fillable = [
        'id',
        'name',
    ];

    public function muscleZone()
    {
        return $this->hasMany(muscleZone::class);
    }
    
}
