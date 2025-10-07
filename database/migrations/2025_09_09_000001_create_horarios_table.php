<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();
            $table->integer('dia_semana'); // 1-7 (Lunes-Domingo)
            $table->time('hora_apertura');
            $table->time('hora_cierre');
            $table->boolean('activo')->default(true);
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->unique(['dia_semana']);
        });

        // Insertar horarios por defecto
        DB::table('horarios')->insert([
            // Lunes a Viernes: 7:00 - 00:27
            ['dia_semana' => 1, 'hora_apertura' => '07:00:00', 'hora_cierre' => '00:27:00', 'activo' => true],
            ['dia_semana' => 2, 'hora_apertura' => '07:00:00', 'hora_cierre' => '00:27:00', 'activo' => true],
            ['dia_semana' => 4, 'hora_apertura' => '07:00:00', 'hora_cierre' => '00:27:00', 'activo' => true],
            ['dia_semana' => 5, 'hora_apertura' => '07:00:00', 'hora_cierre' => '00:27:00', 'activo' => true],
            
            // Miércoles: 8:13 - 00:27
            ['dia_semana' => 3, 'hora_apertura' => '08:13:00', 'hora_cierre' => '00:27:00', 'activo' => true],
            
            // Sábado y Domingo: cerrado
            ['dia_semana' => 6, 'hora_apertura' => '00:00:00', 'hora_cierre' => '00:00:00', 'activo' => false],
            ['dia_semana' => 7, 'hora_apertura' => '00:00:00', 'hora_cierre' => '00:00:00', 'activo' => false],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('horarios');
    }
};