<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // SQL válido para MySQL/MariaDB antiguos
        DB::statement('ALTER TABLE clientes CHANGE ci_nit numero_documento VARCHAR(30) NOT NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE clientes CHANGE numero_documento ci_nit INT(11) NOT NULL');
    }
};
