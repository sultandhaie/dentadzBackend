<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_code',
        'patient_id',
        'dentist_id',
        'appointment_id',
        'medications',
        'instructions',
        'prescribed_date',
        'validity_date',
        'status',
        'clinic_id',
    ];

    protected function casts(): array
    {
        return [
            'prescribed_date' => 'date',
            'validity_date' => 'date',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function dentist()
    {
        return $this->belongsTo(User::class, 'dentist_id');
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}