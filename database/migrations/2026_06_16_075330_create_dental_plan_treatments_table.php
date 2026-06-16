<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dental_plan_treatments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dental_plan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('treatment_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('tooth_number');
            $table->string('treatment_name');
            $table->string('category');
            $table->string('dentist');
            $table->string('duration')->nullable();
            $table->decimal('price', 10, 2);
            $table->enum('status', ['À venir', 'En cours', 'Terminé', 'Annulé'])->default('À venir');
            $table->date('appointment_date')->nullable();
            $table->timestamps();
            
            $table->index(['dental_plan_id', 'status']);
            $table->index('tooth_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dental_plan_treatments');
    }
};