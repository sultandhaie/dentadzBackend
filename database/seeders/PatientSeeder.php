<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $clinic = \App\Models\Clinic::first();
        $dentists = User::where('role', 'dentist')->pluck('id')->toArray();
        $adminId = User::where('role', 'admin')->first()?->id;

        $patients = [
            [
                'first_name' => 'Ahmed',
                'last_name' => 'Benali',
                'phone' => '0555 22 33 44',
                'email' => 'ahmed.benali@email.com',
                'birth_date' => '1992-03-15',
                'age' => 34,
                'gender' => 'Homme',
                'address' => '15 Rue des Martyrs, Alger',
                'blood_type' => 'O+',
                'allergies' => 'Pénicilline',
                'medical_notes' => 'Hypertension contrôlée',
                'emergency_contact' => 'Fatima Benali',
                'emergency_phone' => '0555 22 33 45',
                'status' => 'En traitement',
                'balance' => 25000,
                'assigned_dentist_id' => $dentists[0] ?? $adminId,
                'clinic_id' => $clinic->id,
            ],
            [
                'first_name' => 'Sara',
                'last_name' => 'Khaldi',
                'phone' => '0661 10 20 30',
                'email' => 'sara.khaldi@email.com',
                'birth_date' => '1997-07-22',
                'age' => 29,
                'gender' => 'Femme',
                'address' => '28 Rue Didouche Mourad, Alger',
                'blood_type' => 'A+',
                'allergies' => 'Aucune',
                'medical_notes' => 'RAS',
                'emergency_contact' => 'Karim Khaldi',
                'emergency_phone' => '0661 10 20 31',
                'status' => 'Actif',
                'balance' => 0,
                'assigned_dentist_id' => $dentists[1] ?? $adminId,
                'clinic_id' => $clinic->id,
            ],
            [
                'first_name' => 'Mohamed',
                'last_name' => 'Amrani',
                'phone' => '0770 55 44 66',
                'email' => 'mohamed.amrani@email.com',
                'birth_date' => '1984-11-08',
                'age' => 42,
                'gender' => 'Homme',
                'address' => '5 Boulevard des Frères Bouadou, Oran',
                'blood_type' => 'B+',
                'allergies' => 'Latex',
                'medical_notes' => 'Diabète type 2',
                'emergency_contact' => 'Leila Amrani',
                'emergency_phone' => '0770 55 44 67',
                'status' => 'En traitement',
                'balance' => 8000,
                'assigned_dentist_id' => $dentists[1] ?? $adminId,
                'clinic_id' => $clinic->id,
            ],
            [
                'first_name' => 'Lina',
                'last_name' => 'Cherif',
                'phone' => '0550 33 44 55',
                'email' => 'lina.cherif@email.com',
                'birth_date' => '2000-01-12',
                'age' => 26,
                'gender' => 'Femme',
                'address' => '12 Rue Hassiba Ben Bouali, Alger',
                'blood_type' => 'AB+',
                'allergies' => 'Aucune',
                'medical_notes' => 'RAS',
                'emergency_contact' => 'Samir Cherif',
                'emergency_phone' => '0550 33 44 56',
                'status' => 'Actif',
                'balance' => 0,
                'assigned_dentist_id' => $dentists[0] ?? $adminId,
                'clinic_id' => $clinic->id,
            ],
            [
                'first_name' => 'Yacine',
                'last_name' => 'Saadi',
                'phone' => '0777 44 55 66',
                'email' => 'yacine.saadi@email.com',
                'birth_date' => '1995-05-30',
                'age' => 31,
                'gender' => 'Homme',
                'address' => '45 Rue Larbi Ben M\'hidi, Constantine',
                'blood_type' => 'O-',
                'allergies' => 'Aspirine',
                'medical_notes' => 'Antécédent extraction dent 36',
                'emergency_contact' => 'Amina Saadi',
                'emergency_phone' => '0777 44 55 67',
                'status' => 'En retard',
                'balance' => 5000,
                'assigned_dentist_id' => $dentists[0] ?? $adminId,
                'clinic_id' => $clinic->id,
            ],
            [
                'first_name' => 'Nadia',
                'last_name' => 'Boudiaf',
                'phone' => '0560 12 34 56',
                'email' => 'nadia.boudiaf@email.com',
                'birth_date' => '1988-09-18',
                'age' => 38,
                'gender' => 'Femme',
                'address' => '8 Rue Krim Belkacem, Annaba',
                'blood_type' => 'A-',
                'allergies' => 'Aucune',
                'medical_notes' => 'RAS',
                'emergency_contact' => 'Rachid Boudiaf',
                'emergency_phone' => '0560 12 34 57',
                'status' => 'Actif',
                'balance' => 0,
                'assigned_dentist_id' => $dentists[1] ?? $adminId,
                'clinic_id' => $clinic->id,
            ],
            [
                'first_name' => 'Rachid',
                'last_name' => 'Hassaine',
                'phone' => '0654 56 78 90',
                'email' => 'rachid.hassaine@email.com',
                'birth_date' => '1979-12-03',
                'age' => 45,
                'gender' => 'Homme',
                'address' => '22 Rue Colonel Lotfi, Blida',
                'blood_type' => 'B-',
                'allergies' => 'Iode',
                'medical_notes' => 'Parodontite',
                'emergency_contact' => 'Salima Hassaine',
                'emergency_phone' => '0654 56 78 91',
                'status' => 'En traitement',
                'balance' => 12000,
                'assigned_dentist_id' => $dentists[2] ?? $adminId,
                'clinic_id' => $clinic->id,
            ],
            [
                'first_name' => 'Imane',
                'last_name' => 'Ferhat',
                'phone' => '0541 98 76 54',
                'email' => 'imane.ferhat@email.com',
                'birth_date' => '1999-04-25',
                'age' => 27,
                'gender' => 'Femme',
                'address' => '3 Rue des Frères Aissou, Tizi Ouzou',
                'blood_type' => 'O+',
                'allergies' => 'Aucune',
                'medical_notes' => 'Première consultation',
                'emergency_contact' => 'Yacine Ferhat',
                'emergency_phone' => '0541 98 76 55',
                'status' => 'Nouveau',
                'balance' => 0,
                'assigned_dentist_id' => $dentists[2] ?? $adminId,
                'clinic_id' => $clinic->id,
            ],
        ];

        $clinicPrefix = strtoupper(substr($clinic->slug, 0, 3));

        foreach ($patients as $index => $patient) {
            $patient['patient_code'] = 'P-' . $clinicPrefix . '-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT);
            Patient::create($patient);
        }
    }
}