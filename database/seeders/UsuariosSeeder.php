<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'name' => 'Carlos',
                'apellidos' => 'Martínez García',
                'dni' => '12345678A',
                'telefono' => '612345678',
                'email' => 'carlos.martinez@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'Laura',
                'apellidos' => 'García López',
                'dni' => '23456789B',
                'telefono' => '623456789',
                'email' => 'laura.garcia@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'Javier',
                'apellidos' => 'Rodríguez Pérez',
                'dni' => '34567890C',
                'telefono' => '634567890',
                'email' => 'javier.rodriguez@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'María',
                'apellidos' => 'López Sánchez',
                'dni' => '45678901D',
                'telefono' => '645678901',
                'email' => 'maria.lopez@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'Pedro',
                'apellidos' => 'Sánchez Fernández',
                'dni' => '56789012E',
                'telefono' => '656789012',
                'email' => 'pedro.sanchez@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'Ana',
                'apellidos' => 'Fernández Torres',
                'dni' => '67890123F',
                'telefono' => '667890123',
                'email' => 'ana.fernandez@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'Miguel',
                'apellidos' => 'Torres Díaz',
                'dni' => '78901234G',
                'telefono' => '678901234',
                'email' => 'miguel.torres@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'Carmen',
                'apellidos' => 'Díaz Ruiz',
                'dni' => '89012345H',
                'telefono' => '689012345',
                'email' => 'carmen.diaz@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'David',
                'apellidos' => 'Ruiz Moreno',
                'dni' => '90123456I',
                'telefono' => '690123456',
                'email' => 'david.ruiz@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
            [
                'name' => 'Elena',
                'apellidos' => 'Moreno Castro',
                'dni' => '01234567J',
                'telefono' => '601234567',
                'email' => 'elena.moreno@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ],
        ];

        foreach ($usuarios as $usuario) {
            User::create($usuario);
        }
    }
}
