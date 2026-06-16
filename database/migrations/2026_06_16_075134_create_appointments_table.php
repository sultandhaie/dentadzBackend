<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('appointment_code')->unique();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dentist_id')->constrained('users')->cascadeOnDelete();
            $table->date('appointment_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('treatment');
            $table->enum('status', ['Confirmé', 'En attente', 'En consultation', 'Terminé', 'Annulé', 'Absent', 'Reporté'])->default('En attente');
            $table->string('color')->nullable();
            $table->text('notes')->nullable();
            $table->string('room')->nullable();
            $table->timestamps();
            
            $table->index(['appointment_date', 'dentist_id']);
            $table->index('status');
            $table->index('patient_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};