<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->string('prescription_code')->unique();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dentist_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->text('medications');
            $table->text('instructions')->nullable();
            $table->date('prescribed_date');
            $table->date('validity_date')->nullable();
            $table->enum('status', ['Brouillon', 'Active', 'Expirée', 'Annulée'])->default('Brouillon');
            $table->timestamps();
            
            $table->index(['patient_id', 'prescribed_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};