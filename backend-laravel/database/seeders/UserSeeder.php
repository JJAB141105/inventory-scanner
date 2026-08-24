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
        $bodegueroRole = Role::where('name', 'bodeguero')->first();

        User::firstOrCreate(
            ['email' => 'bodeguero@elyunque.com'],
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