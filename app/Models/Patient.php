<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_code',
        'first_name',
        'last_name',
        'phone',
        'birth_date',
        'age',
        'gender',
        'address',
        'blood_type',
        'allergies',
        'medical_notes',
        'emergency_contact',
        'emergency_phone',
        'status',
        'balance',
        'assigned_dentist_id',
        'clinic_id',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'age' => 'integer',
            'balance' => 'decimal:2',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'patient_code';
    }

    public function assignedDentist()
    {
        return $this->belongsTo(User::class, 'assigned_dentist_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function dentalPlans()
    {
        return $this->hasMany(DentalPlan::class);
    }

    public function waitingRoomEntries()
    {
        return $this->hasMany(WaitingRoom::class);
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getPhoneAttribute($value): string
    {
        return $value;
    }
}