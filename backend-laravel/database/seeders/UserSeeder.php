<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')-> first();
        $auditorRole = Role::where('name', 'auditor')->first();
        $bodegueroRole = Role::where('name', 'bodeguero')->first();

        User::firstOrCreate(
            ['email'=> 'admin@example.com'],
            [
                'name' => 'Admin',
                'last_name' => 'Prueba',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole?->id ?? 1,
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'auditor@example.com'],
            [
                'name' => 'Auditor',
                'last_name' => 'Prueba',
                'password' => Hash::make('password123'),
                'role_id' => $auditorRole?->id ?? 2,
                'is_active' => true
            ]
        );

        User::firstOrCreate(
            ['email' => 'bodeguero@example.com'],
            [
                'name' => 'Bodeguero',
                'last_name' => 'Prueba',
                'password' => Hash::make('password123'),
                'role_id' => $bodegueroRole?->id ?? 3,
                'is_active' => true,
            ]
        );
    }
}