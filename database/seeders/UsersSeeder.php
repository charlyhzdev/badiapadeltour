<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuarios = [
            [
                'name' => 'Carlos López',
                'email' => 'carlos.lopez@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'María García',
                'email' => 'maria.garcia@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Pedro Martínez',
                'email' => 'pedro.martinez@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Laura Sánchez',
                'email' => 'laura.sanchez@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Javier Rodríguez',
                'email' => 'javier.rodriguez@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Ana Fernández',
                'email' => 'ana.fernandez@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Miguel Torres',
                'email' => 'miguel.torres@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Carmen Ruiz',
                'email' => 'carmen.ruiz@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'David Jiménez',
                'email' => 'david.jimenez@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Isabel Moreno',
                'email' => 'isabel.moreno@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Antonio Álvarez',
                'email' => 'antonio.alvarez@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Rosa Romero',
                'email' => 'rosa.romero@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Francisco Navarro',
                'email' => 'francisco.navarro@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Lucía Díaz',
                'email' => 'lucia.diaz@example.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Manuel Serrano',
                'email' => 'manuel.serrano@example.com',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($usuarios as $usuario) {
            User::firstOrCreate(
                ['email' => $usuario['email']],
                $usuario
            );
        }

        $this->command->info('✓ Usuarios de prueba creados');
    }
}
