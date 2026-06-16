<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $clinic = \App\Models\Clinic::first();
        $patients = Patient::pluck('id')->toArray();
        $dentists = User::where('role', 'dentist')->pluck('id')->toArray();
        $adminId = User::where('role', 'admin')->first()?->id;

        $today = Carbon::today();
        
        $appointments = [
            [
                'patient_id' => $patients[0] ?? 1,
                'dentist_id' => $dentists[0] ?? $adminId,
                'appointment_date' => $today->copy()->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '09:30',
                'treatment' => 'Détartrage',
                'status' => 'Confirmé',
                'color' => 'blue',
                'notes' => 'Contrôle semestriel',
                'room' => 'Cabinet 01',
            ],
            [
                'patient_id' => $patients[1] ?? 2,
                'dentist_id' => $dentists[1] ?? $adminId,
                'appointment_date' => $today->copy()->format('Y-m-d'),
                'start_time' => '09:30',
                'end_time' => '10:00',
                'treatment' => 'Consultation',
                'status' => 'En attente',
                'color' => 'orange',
                'notes' => 'Douleur molaire droite',
                'room' => 'Cabinet 02',
            ],
            [
                'patient_id' => $patients[2] ?? 3,
                'dentist_id' => $dentists[1] ?? $adminId,
                'appointment_date' => $today->copy()->format('Y-m-d'),
                'start_time' => '10:00',
                'end_time' => '10:45',
                'treatment' => 'Extraction',
                'status' => 'En consultation',
                'color' => 'purple',
                'notes' => 'Dent 36 - extraction simple',
                'room' => 'Cabinet 02',
            ],
            [
                'patient_id' => $patients[3] ?? 4,
                'dentist_id' => $dentists[0] ?? $adminId,
                'appointment_date' => $today->copy()->format('Y-m-d'),
                'start_time' => '11:00',
                'end_time' => '12:30',
                'treatment' => 'Orthodontie',
                'status' => 'Confirmé',
                'color' => 'blue',
                'notes' => 'Contrôle appareil',
                'room' => 'Cabinet 01',
            ],
            [
                'patient_id' => $patients[4] ?? 5,
                'dentist_id' => $dentists[2] ?? $adminId,
                'appointment_date' => $today->copy()->format('Y-m-d'),
                'start_time' => '12:00',
                'end_time' => '12:45',
                'treatment' => 'Plombage',
                'status' => 'Terminé',
                'color' => 'green',
                'notes' => 'Dent 26 - composite',
                'room' => 'Cabinet 03',
            ],
            [
                'patient_id' => $patients[5] ?? 6,
                'dentist_id' => $dentists[1] ?? $adminId,
                'appointment_date' => $today->copy()->addDay()->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '09:30',
                'treatment' => 'Détartrage',
                'status' => 'Confirmé',
                'color' => 'blue',
                'notes' => '',
                'room' => 'Cabinet 02',
            ],
            [
                'patient_id' => $patients[6] ?? 7,
                'dentist_id' => $dentists[2] ?? $adminId,
                'appointment_date' => $today->copy()->addDay()->format('Y-m-d'),
                'start_time' => '10:30',
                'end_time' => '11:30',
                'treatment' => 'Traitement canalaire',
                'status' => 'Confirmé',
                'color' => 'blue',
                'notes' => 'Dent 16',
                'room' => 'Cabinet 03',
            ],
            [
                'patient_id' => $patients[7] ?? 8,
                'dentist_id' => $dentists[2] ?? $adminId,
                'appointment_date' => $today->copy()->addDays(2)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '14:30',
                'treatment' => 'Consultation',
                'status' => 'En attente',
                'color' => 'orange',
                'notes' => 'Première visite',
                'room' => 'Cabinet 03',
            ],
            [
                'patient_id' => $patients[0] ?? 1,
                'dentist_id' => $dentists[0] ?? $adminId,
                'appointment_date' => $today->copy()->addDays(3)->format('Y-m-d'),
                'start_time' => '11:00',
                'end_time' => '12:30',
                'treatment' => 'Couronne',
                'status' => 'Confirmé',
                'color' => 'blue',
                'notes' => 'Pose couronne céramique dent 16',
                'room' => 'Cabinet 01',
            ],
            [
                'patient_id' => $patients[3] ?? 4,
                'dentist_id' => $dentists[0] ?? $adminId,
                'appointment_date' => $today->copy()->addDays(5)->format('Y-m-d'),
                'start_time' => '10:00',
                'end_time' => '10:30',
                'treatment' => 'Consultation',
                'status' => 'Confirmé',
                'color' => 'blue',
                'notes' => 'Suivi orthodontie',
                'room' => 'Cabinet 01',
            ],
        ];

        foreach ($appointments as $index => $appointment) {
            $appointment['appointment_code'] = 'RDV-' . str_pad($index + 245, 6, '0', STR_PAD_LEFT);
            $appointment['clinic_id'] = $clinic->id;
            Appointment::create($appointment);
        }
    }
}