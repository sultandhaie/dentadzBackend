<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DentalPlanTreatment extends Model
{
    use HasFactory;

    protected $fillable = [
        'dental_plan_id',
        'treatment_id',
        'tooth_number',
        'treatment_name',
        'category',
        'dentist',
        'duration',
        'price',
        'status',
        'appointment_date',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'appointment_date' => 'date',
        ];
    }

    public function dentalPlan()
    {
        return $this->belongsTo(DentalPlan::class);
    }

    public function treatment()
    {
        return $this->belongsTo(Treatment::class);
    }
}