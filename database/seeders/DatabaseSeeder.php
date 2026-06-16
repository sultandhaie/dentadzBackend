<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ClinicSettingSeeder::class,
            TreatmentSeeder::class,
            PatientSeeder::class,
            AppointmentSeeder::class,
            PaymentSeeder::class,
            PrescriptionSeeder::class,
            DentalPlanSeeder::class,
            WaitingRoomSeeder::class,
        ]);
    }
}