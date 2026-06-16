<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\WaitingRoom;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class WaitingRoomSeeder extends Seeder
{
    public function run(): void
    {
        $clinic = \App\Models\Clinic::first();
        $today = Carbon::today();

        $queueEntries = [
            [
                'patient_index' => 0,
                'appointment_code' => 'RDV-000245',
                'queue_number' => 1,
                'appointment_time' => '09:00',
                'appointment_label' => 'Contrôle semestriel',
                'treatment' => 'Détartrage',
                'waiting_time' => '15 min',
                'status' => 'En consultation',
                'estimated_price' => 3000,
            ],
            [
                'patient_index' => 1,
                'appointment_code' => 'RDV-000246',
                'queue_number' => 2,
                'appointment_time' => '09:30',
                'appointment_label' => 'Douleur molaire droite',
                'treatment' => 'Consultation',
                'waiting_time' => '10 min',
                'status' => 'En attente',
                'estimated_price' => 1500,
            ],
            [
                'patient_index' => 2,
                'appointment_code' => 'RDV-000247',
                'queue_number' => 3,
                'appointment_time' => '10:00',
                'appointment_label' => 'Dent 36 - extraction simple',
                'treatment' => 'Extraction',
                'waiting_time' => '0 min',
                'status' => 'En attente',
                'estimated_price' => 5000,
            ],
            [
                'patient_index' => 3,
                'appointment_code' => 'RDV-000248',
                'queue_number' => 4,
                'appointment_time' => '11:00',
                'appointment_label' => 'Contrôle appareil',
                'treatment' => 'Orthodontie',
                'waiting_time' => '0 min',
                'status' => 'En attente',
                'estimated_price' => 25000,
            ],
        ];

        foreach ($queueEntries as $entry) {
            $patients = Patient::pluck('id')->toArray();
            $appointments = Appointment::pluck('id')->toArray();

            $patientId = $patients[$entry['patient_index']] ?? 1;

            $appointment = Appointment::where('appointment_code', $entry['appointment_code'])->first();
            $appointmentId = $appointment?->id ?? ($appointments[$entry['patient_index']] ?? 1);

            $entry['patient_id'] = $patientId;
            $entry['appointment_id'] = $appointmentId;
            $entry['queue_code'] = 'Q-' . str_pad($entry['queue_number'], 3, '0', STR_PAD_LEFT);
            $entry['clinic_id'] = $clinic->id;

            unset($entry['patient_index'], $entry['appointment_code']);

            WaitingRoom::create($entry);
        }
    }
}
