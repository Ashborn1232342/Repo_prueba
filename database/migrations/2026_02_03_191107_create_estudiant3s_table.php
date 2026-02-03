<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('estudiant3s', function (Blueprint $table) {
            $table->id();
                 $table->String('Nombre_Completo');
            $table->String('Correo_electronico');
            $table->String('Telefono');
            $table->String('Direccion');
            $table->String('Num_cuenta_institucional')->unique();
            $table->String('Ingreso')->unique();
            $table->String('Lugar_Origen')->unique();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiant3s');
    }
};
