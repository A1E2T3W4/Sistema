<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Qualification extends Model
{
    protected $table = 'qualification';

    protected $fillable = [
        'name',
        'description',
    ];

     public function nurses()
    {
        return $this->hasMany(Nurse::class, 'Qualification_id');
    }
}