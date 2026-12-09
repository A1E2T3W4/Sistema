<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $table = 'patients';

  protected $fillable = [
    'patient_code',
    'name',
    'birthDate',
    'gender',
    'phone',
    'address',
    'BI',
];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
