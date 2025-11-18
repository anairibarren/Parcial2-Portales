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
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Cliente
            $table->foreignId('service_id')->constrained()->onDelete('cascade'); // Servicio agendado
            $table->dateTime('scheduled_at'); // Fecha y hora del turno
            $table->integer('points')->default(0); // Puntos ganados por este turno
            $table->string('status')->default('pending'); // Estado: pending, confirmed, canceled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};