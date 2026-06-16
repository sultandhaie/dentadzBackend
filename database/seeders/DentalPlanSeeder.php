<?php

namespace Database\Seeders;

use App\Models\DentalPlan;
use App\Models\DentalPlanTreatment;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DentalPlanSeeder extends Seeder
{
    public function run(): void
    {
        $clinic = \App\Models\Clinic::first();
        $patients = Patient::all();
        $dentists = User::where('role', 'dentist')->get();
        $treatments = Treatment::all();
        $adminId = User::where('role', 'admin')->first()?->id;

        $plans = [
            [
                'patient' => 0,
                'dentist' => 0,
                'status' => 'En cours',
                'discount' => 5000,
                'paid_amount' => 15000,
                'notes' => 'Plan complet pour Ahmed Benali',
                'treatments' => [
                    ['treatment' => 0, 'tooth' => '16', 'status' => 'Terminé', 'appointment_date' => '2026-01-15'],
                    ['treatment' => 6, 'tooth' => '16', 'status' => 'À venir', 'appointment_date' => '2026-06-20'],
                    ['treatment' => 2, 'tooth' => '36', 'status' => 'À venir', 'appointment_date' => '2026-07-01'],
                ],
            ],
            [
                'patient' => 2,
                'dentist' => 1,
                'status' => 'En cours',
                'discount' => 0,
                'paid_amount' => 5000,
                'notes' => 'Extraction + implant pour Mohamed Amrani',
                'treatments' => [
                    ['treatment' => 3, 'tooth' => '36', 'status' => 'Terminé', 'appointment_date' => '2026-03-10'],
                    ['treatment' => 7, 'tooth' => '36', 'status' => 'À venir', 'appointment_date' => '2026-08-15'],
                ],
            ],
            [
                'patient' => 6,
                'dentist' => 2,
                'status' => 'En cours',
                'discount' => 2000,
                'paid_amount' => 8000,
                'notes' => 'Traitement canalaire et couronne Rachid Hassaine',
                'treatments' => [
                    ['treatment' => 8, 'tooth' => '16', 'status' => 'Terminé', 'appointment_date' => '2026-04-20'],
                    ['treatment' => 6, 'tooth' => '16', 'status' => 'À venir', 'appointment_date' => '2026-06-25'],
                ],
            ],
            [
                'patient' => 4,
                'dentist' => 0,
                'status' => 'Terminé',
                'discount' => 1000,
                'paid_amount' => 10000,
                'notes' => 'Plan terminé Yacine Saadi',
                'treatments' => [
                    ['treatment' => 0, 'tooth' => 'Toutes', 'status' => 'Terminé', 'appointment_date' => '2025-11-10'],
                    ['treatment' => 5, 'tooth' => 'Toutes', 'status' => 'Terminé', 'appointment_date' => '2025-12-01'],
                ],
            ],
            [
                'patient' => 1,
                'dentist' => 1,
                'status' => 'En cours',
                'discount' => 3000,
                'paid_amount' => 12000,
                'notes' => 'Orthodontie Sara Khaldi',
                'treatments' => [
                    ['treatment' => 4, 'tooth' => 0, 'status' => 'En cours', 'appointment_date' => '2026-02-01'],
                    ['treatment' => 13, 'tooth' => 0, 'status' => 'Terminé', 'appointment_date' => '2026-01-10'],
                ],
            ],
        ];

        foreach ($plans as $index => $plan) {
            $treatmentsData = $plan['treatments'];
            $patientIdx = $plan['patient'];
            $dentistIdx = $plan['dentist'];
            unset($plan['treatments'], $plan['patient'], $plan['dentist']);

            $plan['patient_id'] = $patients[$patientIdx]?->id ?? 1;
            $plan['created_by'] = $dentists[$dentistIdx]?->id ?? $adminId;
            $plan['plan_code'] = 'PLAN-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
            $plan['created_date'] = Carbon::now()->subDays(rand(30, 120));
            $plan['updated_date'] = Carbon::now();

            $totalAmount = 0;
            $treatmentsToCreate = [];

                $dentistName = $dentists[$dentistIdx]?->name ?? 'Dr. Benali';
                foreach ($treatmentsData as $td) {
                $treatment = $treatments[$td['treatment']] ?? null;
                if ($treatment) {
                    $totalAmount += $treatment->price;
                    $treatmentsToCreate[] = [
                        'treatment_id' => $treatment->id,
                        'tooth_number' => $td['tooth'],
                        'treatment_name' => $treatment->name,
                        'category' => $treatment->category,
                        'dentist' => $dentistName,
                        'duration' => $treatment->duration,
                        'price' => $treatment->price,
                        'status' => $td['status'],
                        'appointment_date' => $td['appointment_date'],
                        'created_at' => $plan['created_date'],
                        'updated_at' => $plan['updated_date'],
                    ];
                }
            }

            $plan['total_amount'] = $totalAmount;
            $plan['balance'] = $totalAmount - $plan['discount'] - $plan['paid_amount'];
            $plan['clinic_id'] = $clinic->id;

            $dentalPlan = DentalPlan::create($plan);

            foreach ($treatmentsToCreate as &$td) {
                $td['dental_plan_id'] = $dentalPlan->id;
            }
            unset($td);

            DentalPlanTreatment::insert($treatmentsToCreate);
        }
    }
}
