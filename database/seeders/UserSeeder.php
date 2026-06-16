<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $clinic = Clinic::create([
            'name' => 'DentalClinic Demo',
            'slug' => 'dentalclinic-demo',
            'phone' => '0555000000',
            'email' => 'contact@demo.com',
            'address' => '123 Rue Principale',
            'city' => 'Alger',
            'is_active' => true,
        ]);

        // Admin user
        User::create([
            'name' => 'Dr Benali',
            'email' => 'dr.benali@dentadz.dz',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '0555 12 34 56',
            'specialty' => 'Chirurgie & Prothèse',
            'license_number' => 'ORD-2010-001',
            'hourly_rate' => 0,
            'is_active' => true,
            'settings' => ['theme' => 'light', 'language' => 'fr'],
            'clinic_id' => $clinic->id,
        ]);

        // Dentists
        User::create([
            'name' => 'Dr Amrani',
            'email' => 'dr.amrani@dentadz.dz',
            'password' => Hash::make('password123'),
            'role' => 'dentist',
            'phone' => '0555 22 33 44',
            'specialty' => 'Soins Conservateurs',
            'license_number' => 'ORD-2015-042',
            'hourly_rate' => 8000,
            'is_active' => true,
            'settings' => ['theme' => 'light', 'language' => 'fr'],
            'clinic_id' => $clinic->id,
        ]);

        User::create([
            'name' => 'Dr Cherif',
            'email' => 'dr.cherif@dentadz.dz',
            'password' => Hash::make('password123'),
            'role' => 'dentist',
            'phone' => '0555 33 44 55',
            'specialty' => 'Orthodontie',
            'license_number' => 'ORD-2018-017',
            'hourly_rate' => 10000,
            'is_active' => true,
            'settings' => ['theme' => 'light', 'language' => 'fr'],
            'clinic_id' => $clinic->id,
        ]);

        // Receptionists
        User::create([
            'name' => 'Sara Receptionniste',
            'email' => 'sara@dentadz.dz',
            'password' => Hash::make('password123'),
            'role' => 'receptionist',
            'phone' => '0555 44 55 66',
            'specialty' => null,
            'license_number' => null,
            'hourly_rate' => 2500,
            'is_active' => true,
            'settings' => ['theme' => 'light', 'language' => 'fr'],
            'clinic_id' => $clinic->id,
        ]);

        User::create([
            'name' => 'Ahmed Assistant',
            'email' => 'ahmed@dentadz.dz',
            'password' => Hash::make('password123'),
            'role' => 'assistant',
            'phone' => '0555 55 66 77',
            'specialty' => null,
            'license_number' => null,
            'hourly_rate' => 2000,
            'is_active' => true,
            'settings' => ['theme' => 'light', 'language' => 'fr'],
            'clinic_id' => $clinic->id,
        ]);
    }
}