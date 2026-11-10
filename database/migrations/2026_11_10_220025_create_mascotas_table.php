<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Refugio
            $table->string('nombre');
            $table->string('especie'); // Perro, Gato, etc.
            $table->string('raza');
            $table->integer('edad'); // En meses o años
            $table->string('sexo'); // Macho / Hembra
            $table->text('descripcion');
            $table->string('caracter');
            $table->text('requisitos');
            $table->string('imagen')->nullable();
            $table->enum('estado', ['disponible', 'en_proceso', 'adoptado'])->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};