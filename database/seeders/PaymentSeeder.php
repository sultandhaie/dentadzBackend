<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $clinic = \App\Models\Clinic::first();
        $patients = Patient::pluck('id')->toArray();
        $appointments = Appointment::pluck('id')->toArray();

        $payments = [
            [
                'patient_id' => $patients[3] ?? 4,
                'appointment_id' => $appointments[4] ?? 5,
                'amount' => 25000,
                'method' => 'Cash',
                'status' => 'Payé',
                'invoice_number' => 'FAC-2026-001',
                'notes' => 'Paiement complet orthodontie',
                'payment_date' => Carbon::today()->subDays(2)->format('Y-m-d'),
            ],
            [
                'patient_id' => $patients[2] ?? 3,
                'appointment_id' => $appointments[2] ?? 3,
                'amount' => 8000,
                'method' => 'BaridiMob',
                'status' => 'Payé',
                'invoice_number' => 'FAC-2026-002',
                'notes' => 'Paiement extraction',
                'payment_date' => Carbon::today()->subDays(3)->format('Y-m-d'),
            ],
            [
                'patient_id' => $patients[4] ?? 5,
                'appointment_id' => $appointments[0] ?? 1,
                'amount' => 15000,
                'method' => 'Cash',
                'status' => 'Partiel',
                'invoice_number' => 'FAC-2026-003',
                'notes' => 'Acompte couronne - reste 5000 DA',
                'payment_date' => Carbon::today()->subDays(1)->format('Y-m-d'),
            ],
            [
                'patient_id' => $patients[1] ?? 2,
                'appointment_id' => $appointments[1] ?? 2,
                'amount' => 6000,
                'method' => 'CCP',
                'status' => 'Payé',
                'invoice_number' => 'FAC-2026-004',
                'notes' => 'Plombage dent 26',
                'payment_date' => Carbon::today()->format('Y-m-d'),
            ],
            [
                'patient_id' => $patients[0] ?? 1,
                'appointment_id' => null,
                'amount' => 12000,
                'method' => 'Cash',
                'status' => 'Payé',
                'invoice_number' => 'FAC-2026-005',
                'notes' => 'Traitement canalaire dent 14',
                'payment_date' => Carbon::today()->subDays(5)->format('Y-m-d'),
            ],
            [
                'patient_id' => $patients[5] ?? 6,
                'appointment_id' => $appointments[5] ?? 6,
                'amount' => 3000,
                'method' => 'Carte',
                'status' => 'Payé',
                'invoice_number' => 'FAC-2026-006',
                'notes' => 'Détartrage',
                'payment_date' => Carbon::today()->subDays(4)->format('Y-m-d'),
            ],
            [
                'patient_id' => $patients[6] ?? 7,
                'appointment_id' => null,
                'amount' => 18000,
                'method' => 'Virement',
                'status' => 'En attente',
                'invoice_number' => 'FAC-2026-007',
                'notes' => 'Couronne - en attente validation',
                'payment_date' => Carbon::today()->format('Y-m-d'),
            ],
            [
                'patient_id' => $patients[2] ?? 3,
                'appointment_id' => null,
                'amount' => 5000,
                'method' => 'Cash',
                'status' => 'En attente',
                'invoice_number' => 'FAC-2026-008',
                'notes' => 'Reste à payer plombage',
                'payment_date' => Carbon::today()->addDays(2)->format('Y-m-d'),
            ],
        ];

        foreach ($payments as $index => $payment) {
            $payment['payment_code'] = 'PAY-' . str_pad($index + 1, 6, '0', STR_PAD_LEFT);
            $payment['clinic_id'] = $clinic->id;
            Payment::create($payment);
        }
    }
}