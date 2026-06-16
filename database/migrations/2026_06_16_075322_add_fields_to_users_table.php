<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'dentist', 'receptionist', 'assistant'])->default('receptionist');
            $table->string('phone')->nullable();
            $table->string('specialty')->nullable();
            $table->string('license_number')->nullable();
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->json('settings')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'phone', 'specialty', 'license_number', 
                'hourly_rate', 'is_active', 'last_login_at', 'settings'
            ]);
        });
    }
};