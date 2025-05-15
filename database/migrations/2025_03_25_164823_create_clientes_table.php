<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombres'); // Nombre(s) del cliente
            $table->string('primer_apellido'); // Primer apellido
            $table->string('segundo_apellido')->nullable(); // Segundo apellido (opcional)
            $table->string('ci_nit')->unique(); // CI o NIT único
            $table->string('direccion')->nullable(); // Dirección (opcional)
            $table->string('telefono')->nullable(); // Teléfono (opcional)
            $table->timestamps(); // Timestamps para las fechas de creación y actualización
        });
    }

    public function down()
    {
        Schema::dropIfExists('clientes');
    }
};
