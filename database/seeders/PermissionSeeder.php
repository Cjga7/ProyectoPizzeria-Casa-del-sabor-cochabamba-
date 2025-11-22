<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $modulos = [
            'categorias',
            'clientes',
            'mesas',
            'productos',
            'pedidos',
            'detalle_pedidos',
            'comprobantes',
            'usuarios',
            'roles', // 👈 Añadido el módulo "roles"
        ];

        $acciones = ['ver', 'crear', 'editar', 'eliminar'];

        foreach ($modulos as $modulo) {
            foreach ($acciones as $accion) {
                Permission::firstOrCreate([
                    'name' => "$accion $modulo",
                    'guard_name' => 'web',
                ]);
            }
        }

        // Permiso adicional fuera de la estructura modular
        Permission::firstOrCreate([
            'name' => 'ver reportes',
            'guard_name' => 'web',
        ]);
    }
}
