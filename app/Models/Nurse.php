<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Specialty;
use App\Models\Load;

class Nurse extends Model
{
    protected $table = 'nurses';

    protected $fillable = [
        'name',
        'dateOfBirth',
        'gender',
        'BI',
        'email',
        'phone',
        'address',
        'photo',
        'professionalRegistration',
        
    ];

    // Relacionamento com especialidade
    public function specialty()
    {
        return $this->belongsTo(Specialty::class, 'specialty_id');
    }

    // Relacionamento com cargo
    public function cargo()
    {
        return $this->belongsTo(Load::class, 'load_id');
    }


  // Relacionamento com cargo
  public function qualification()
    {
        return $this->belongsTo(Qualification::class, 'qualification_id');
    }
}
