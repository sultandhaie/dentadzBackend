<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waiting_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('queue_code')->unique();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('queue_number');
            $table->string('appointment_time');
            $table->string('appointment_label');
            $table->string('treatment');
            $table->string('waiting_time')->nullable();
            $table->enum('status', ['En attente', 'En consultation', 'Prochain', 'Terminé', 'Absent'])->default('En attente');
            $table->decimal('estimated_price', 10, 2)->nullable();
            $table->timestamps();
            
            $table->index(['queue_number', 'status']);
            $table->index('patient_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waiting_rooms');
    }
};