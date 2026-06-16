<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaitingRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'queue_code',
        'patient_id',
        'appointment_id',
        'queue_number',
        'appointment_time',
        'appointment_label',
        'treatment',
        'waiting_time',
        'status',
        'estimated_price',
        'clinic_id',
    ];

    protected function casts(): array
    {
        return [
            'queue_number' => 'integer',
            'estimated_price' => 'decimal:2',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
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