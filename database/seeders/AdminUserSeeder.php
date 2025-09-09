<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Busca el rol "admin". Si no existe, lo crea.
        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            ['guard_name' => 'web']
        );

        // Crea el usuario administrador
        $admin = User::create([
            'documento'   => '1007251827', // Puedes ajustar este valor
            'email'       => 'admin@example.com',
            'first_name'  => 'Admin',
            'last_name'   => 'User',
            'password'    => Hash::make('M1007251827'), // Cambia "password" por la contraseña deseada
            'role_id'     => $adminRole->id,
        ]);

        // Si utilizas spatie/laravel-permission, también puedes asignar el rol:
        $admin->assignRole('admin');
    }
}
