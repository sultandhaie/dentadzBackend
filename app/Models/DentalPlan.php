<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DentalPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_code',
        'patient_id',
        'created_by',
        'status',
        'total_amount',
        'discount',
        'paid_amount',
        'balance',
        'created_date',
        'updated_date',
        'notes',
        'clinic_id',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'discount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'balance' => 'decimal:2',
            'created_date' => 'date',
            'updated_date' => 'date',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function treatments()
    {
        return $this->hasMany(DentalPlanTreatment::class);
    }
}