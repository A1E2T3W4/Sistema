<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Triage extends Model
{
    protected $table = 'triages';

    protected $fillable = [
        'name',
        'temperature',
        'bloodPressure',
        'weight',
        'height',
        'triageDate',
        'triagetime',
    ];

        // Relacionamento com paciente
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}
