<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Triage extends Model
{
    protected $table = 'triages';

    protected $fillable = [
        'patient_id',
        'name',
        'temperature',
        'bloodPressure',
        'weight',
        'height',
        'triageDate',
        'triagetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}