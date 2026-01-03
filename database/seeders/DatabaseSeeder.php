<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seeder para crear usuario administrador por defecto
        $this->call(\Database\Seeders\AdminUserSeeder::class);

        // Seeder para crear complejos y pistas de ejemplo
        $this->call(\Database\Seeders\ComplejoSeeder::class);

        // Seeder para crear usuarios ficticios
        $this->call(\Database\Seeders\UsuariosSeeder::class);

        // Seeder para crear reservas de ejemplo
        $this->call(\Database\Seeders\ReservasSeeder::class);
    }
}
