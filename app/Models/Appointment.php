<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Appointment extends Model
{
     protected $table = 'appointments';

   protected $fillable = [
    'patient_id',
    'doctor_id',
    'specialty_id',
    'nurse_id',
    'message',
    'appointment_date',
    'appointment_time',
    'status',
];

 public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    public function nurse()
    {
        return $this->belongsTo(Nurse::class);
    }

}
