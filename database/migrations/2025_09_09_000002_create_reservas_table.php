<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aula_id')->constrained()->onDelete('cascade');
            $table->foreignId('docente_id')->constrained()->onDelete('cascade');
            $table->string('materia', 200);
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->enum('estado', ['activa', 'completada', 'cancelada'])->default('activa');
            $table->text('descripcion')->nullable();
            $table->timestamps();

            // Índices para búsquedas eficientes
            $table->index(['fecha', 'hora_inicio']);
            $table->index(['aula_id', 'fecha']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservas');
    }
};