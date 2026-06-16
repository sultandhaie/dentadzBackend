<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('category', ['Préventif', 'Diagnostic', 'Conservateur', 'Chirurgical', 'Orthodontie', 'Esthétique', 'Prothèse', 'Autre']);
            $table->string('duration')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('cost_price', 10, 2)->nullable();
            $table->enum('status', ['Actif', 'Inactif'])->default('Actif');
            $table->timestamps();
            
            $table->index('category');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};