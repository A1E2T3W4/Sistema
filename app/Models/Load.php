<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Load extends Model
{
    protected $table = 'load';

    protected $fillable = [
        'name',
        'description',
    ];

      // Um cargo pode pertencer a vários enfermeiros
    public function nurses()
    {
        return $this->hasMany(Nurse::class);
    }
}
  

