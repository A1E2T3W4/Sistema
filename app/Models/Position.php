<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $table = 'load';

    protected $fillable = [
        'name',
        'description'
    ];

     public function nurses()
    {
        return $this->hasMany(Nurse::class, 'load_id');
    }
}
