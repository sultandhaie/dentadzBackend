<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$clinicId = App\Models\User::where('email','dr.amrani@dentadz.dz')->first()->clinic_id;
echo 'clinic_id: '.$clinicId.PHP_EOL;

$appointments = App\Models\Appointment::with(['patient','dentist'])->where('clinic_id', $clinicId)->get();
echo 'Total appointments for clinic: '.$appointments->count().PHP_EOL;

foreach ($appointments as $a) {
    echo $a->appointment_code.' | date='.$a->appointment_date.' | start='.$a->start_time.' | end='.$a->end_time.' | patient='.( $a->patient ? $a->patient->first_name.' '.$a->patient->last_name : 'null').' | dentist='.( $a->dentist ? $a->dentist->name : 'null').' | status='.$a->status.PHP_EOL;
}
