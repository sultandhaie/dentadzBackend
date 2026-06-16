<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_code',
        'patient_id',
        'dentist_id',
        'appointment_date',
        'start_time',
        'end_time',
        'treatment',
        'status',
        'color',
        'notes',
        'room',
        'clinic_id',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'start_time' => 'datetime:H:i',
            'end_time' => 'datetime:H:i',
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

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function waitingRoomEntry()
    {
        return $this->hasOne(WaitingRoom::class, 'appointment_id');
    }
}