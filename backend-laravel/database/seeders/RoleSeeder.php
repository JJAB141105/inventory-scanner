<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(
            ['name' => 'admin'],
            ['description' => 'Administrador del sistema con acceso completo']
        );

        Role::firstOrCreate(
            ['name'=> 'auditor'],
            ['description' => 'Supervisor encargado de realizar revisiones de la bodega']
        );

        Role::firstOrCreate(
            ['name' => 'bodeguero'],
            ['description' => 'Usuario de bodega para escaneo y picking']
        );
    }
}