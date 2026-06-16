<?php

namespace Database\Seeders;

use App\Models\Prescription;
use App\Models\Patient;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PrescriptionSeeder extends Seeder
{
    public function run(): void
    {
        $clinic = \App\Models\Clinic::first();
        $patients = Patient::pluck('id')->toArray();
        $dentists = User::where('role', 'dentist')->pluck('id')->toArray();
        $appointments = Appointment::pluck('id')->toArray();

        $prescriptions = [
            [
                'patient_id' => $patients[0] ?? 1,
                'dentist_id' => $dentists[0] ?? 1,
                'appointment_id' => $appointments[0] ?? 1,
                'medications' => 'Amoxicilline 500mg - 1 cp x 3/jour pendant 7 jours\nIbuprofène 400mg - 1 cp x 3/jour si douleur\nBain de bouche Chlorhexidine 0.12% - 2 fois/jour pendant 10 jours',
                'instructions' => 'Prendre les antibiotiques jusqu\'au bout. Éviter l\'alcool. Bain de bouche après chaque repas.',
                'prescribed_date' => Carbon::today()->subDays(5)->format('Y-m-d'),
                'validity_date' => Carbon::today()->addDays(30)->format('Y-m-d'),
                'status' => 'Active',
            ],
            [
                'patient_id' => $patients[2] ?? 3,
                'dentist_id' => $dentists[1] ?? 2,
                'appointment_id' => $appointments[2] ?? 3,
                'medications' => 'Paracétamol 1g - 1 cp x 4/jour si douleur\nAmoxicilline 500mg - 1 cp x 3/jour pendant 5 jours\nGel gingival (Hyaluronate de sodium) - Application locale 3 fois/jour',
                'instructions' => 'Médicaments à prendre après les repas. Éviter de manger du côté de l\'extraction pendant 24h.',
                'prescribed_date' => Carbon::today()->format('Y-m-d'),
                'validity_date' => Carbon::today()->addDays(30)->format('Y-m-d'),
                'status' => 'Active',
            ],
            [
                'patient_id' => $patients[1] ?? 2,
                'dentist_id' => $dentists[1] ?? 2,
                'appointment_id' => $appointments[1] ?? 2,
                'medications' => 'Gel anesthésiant local (Lidocaïne 2%) - Application avant repas\nBain de bouche au bicarbonate - 3 fois/jour',
                'instructions' => 'Appliquer le gel 10 min avant les repas. Éviter aliments trop chauds/épicés.',
                'prescribed_date' => Carbon::today()->subDays(2)->format('Y-m-d'),
                'validity_date' => Carbon::today()->addDays(15)->format('Y-m-d'),
                'status' => 'Active',
            ],
            [
                'patient_id' => $patients[4] ?? 5,
                'dentist_id' => $dentists[0] ?? 1,
                'appointment_id' => null,
                'medications' => 'Métrodinazole 250mg - 1 cp x 3/jour pendant 7 jours\nBain de bouche Chlorhexidine 0.2% - 2 fois/jour pendant 14 jours',
                'instructions' => 'Traitement parodontal. Contrôle dans 15 jours.',
                'prescribed_date' => Carbon::today()->subDays(10)->format('Y-m-d'),
                'validity_date' => Carbon::today()->addDays(20)->format('Y-m-d'),
                'status' => 'Expirée',
            ],
            [
                'patient_id' => $patients[3] ?? 4,
                'dentist_id' => $dentists[0] ?? 1,
                'appointment_id' => $appointments[9] ?? 10,
                'medications' => 'Ibuprofène 400mg - 1 cp x 3/jour si douleur post-opératoire\nBain de bouche au sérum physiologique - 4 fois/jour pendant 7 jours',
                'instructions' => 'Après pose de couronne. Éviter de mastiquer du côté traité pendant 24h.',
                'prescribed_date' => Carbon::today()->format('Y-m-d'),
                'validity_date' => Carbon::today()->addDays(30)->format('Y-m-d'),
                'status' => 'Brouillon',
            ],
        ];

        foreach ($prescriptions as $index => $prescription) {
            $prescription['prescription_code'] = 'ORD-' . str_pad($index + 1, 6, '0', STR_PAD_LEFT);
            $prescription['clinic_id'] = $clinic->id;
            Prescription::create($prescription);
        }
    }
}