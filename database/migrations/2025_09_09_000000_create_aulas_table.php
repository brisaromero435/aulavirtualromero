<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('aulas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('codigo', 50)->unique();
            $table->integer('capacidad');
            $table->string('ubicacion', 200);
            $table->enum('tipo', [
                'regular', 
                'laboratorio', 
                'auditorio', 
                'inteligente'
            ])->default('regular');
            $table->enum('estado', [
                'disponible',
                'ocupada', 
                'mantenimiento',
                'inactiva'
            ])->default('disponible');
            $table->text('descripcion')->nullable();
            $table->json('caracteristicas')->nullable(); // Para características especiales
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('aulas');
    }
};