<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // Nota: ALTER TABLE CHANGE COLUMN para modificar enum
        Schema::table('pedidos', function (Blueprint $table) {
            // Cambiar la columna estado con nuevos valores del enum
            DB::statement("ALTER TABLE pedidos MODIFY COLUMN estado ENUM('pendiente', 'finalizado') NOT NULL DEFAULT 'pendiente'");
        });
    }

    public function down()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            // Si quieres volver al estado original, cambia el enum a los valores previos
            DB::statement("ALTER TABLE pedidos MODIFY COLUMN estado ENUM('pendiente', 'preparando', 'listo', 'entregado', 'cancelado') NOT NULL DEFAULT 'pendiente'");
        });
    }
};

