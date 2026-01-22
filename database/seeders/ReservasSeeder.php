<?php

namespace Database\Seeders;

use App\Models\Reserva;
use App\Models\User;
use App\Models\Pista;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ReservasSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener todos los usuarios (sin admin)
        $usuarios = User::where('role', 'user')->get();
        
        if ($usuarios->isEmpty()) {
            $this->command->error('No hay usuarios disponibles. Ejecuta UserSeeder primero.');
            return;
        }

        // Obtener usuario admin
        $admin = User::where('role', 'admin')->first();

        // Obtener todas las pistas
        $pistas = Pista::all();

        if ($pistas->isEmpty()) {
            $this->command->error('No hay pistas disponibles para crear reservas.');
            return;
        }

        // Crear reservas para diferentes fechas y horas (múltiplos de 1h)
        $reservas = [
            // Reservas pasadas (completadas)
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->subDays(10)->format('Y-m-d'),
                'hora_inicio' => '09:00:00',
                'hora_fin' => '10:00:00',
                'precio_total' => 25.00,
                'estado' => 'completada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->subDays(9)->format('Y-m-d'),
                'hora_inicio' => '11:00:00',
                'hora_fin' => '13:00:00',
                'precio_total' => 50.00,
                'estado' => 'completada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->subDays(8)->format('Y-m-d'),
                'hora_inicio' => '16:00:00',
                'hora_fin' => '17:00:00',
                'precio_total' => 25.00,
                'estado' => 'completada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->subDays(7)->format('Y-m-d'),
                'hora_inicio' => '18:00:00',
                'hora_fin' => '20:00:00',
                'precio_total' => 50.00,
                'estado' => 'completada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->subDays(6)->format('Y-m-d'),
                'hora_inicio' => '10:00:00',
                'hora_fin' => '11:00:00',
                'precio_total' => 25.00,
                'estado' => 'completada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'hora_inicio' => '15:00:00',
                'hora_fin' => '16:00:00',
                'precio_total' => 25.00,
                'estado' => 'completada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->subDays(4)->format('Y-m-d'),
                'hora_inicio' => '19:00:00',
                'hora_fin' => '21:00:00',
                'precio_total' => 50.00,
                'estado' => 'completada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->subDays(3)->format('Y-m-d'),
                'hora_inicio' => '12:00:00',
                'hora_fin' => '13:00:00',
                'precio_total' => 25.00,
                'estado' => 'completada',
            ],
            
            // Reservas futuras (confirmadas)
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(1)->format('Y-m-d'),
                'hora_inicio' => '10:00:00',
                'hora_fin' => '11:00:00',
                'precio_total' => 25.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(2)->format('Y-m-d'),
                'hora_inicio' => '12:00:00',
                'hora_fin' => '14:00:00',
                'precio_total' => 50.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(3)->format('Y-m-d'),
                'hora_inicio' => '15:00:00',
                'hora_fin' => '16:00:00',
                'precio_total' => 25.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(4)->format('Y-m-d'),
                'hora_inicio' => '17:00:00',
                'hora_fin' => '19:00:00',
                'precio_total' => 50.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(5)->format('Y-m-d'),
                'hora_inicio' => '19:00:00',
                'hora_fin' => '20:00:00',
                'precio_total' => 25.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(6)->format('Y-m-d'),
                'hora_inicio' => '09:00:00',
                'hora_fin' => '10:00:00',
                'precio_total' => 25.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(7)->format('Y-m-d'),
                'hora_inicio' => '11:00:00',
                'hora_fin' => '12:00:00',
                'precio_total' => 25.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(8)->format('Y-m-d'),
                'hora_inicio' => '14:00:00',
                'hora_fin' => '16:00:00',
                'precio_total' => 50.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(9)->format('Y-m-d'),
                'hora_inicio' => '16:00:00',
                'hora_fin' => '17:00:00',
                'precio_total' => 25.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'hora_inicio' => '18:00:00',
                'hora_fin' => '20:00:00',
                'precio_total' => 50.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(11)->format('Y-m-d'),
                'hora_inicio' => '20:00:00',
                'hora_fin' => '21:00:00',
                'precio_total' => 25.00,
                'estado' => 'confirmada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(12)->format('Y-m-d'),
                'hora_inicio' => '10:00:00',
                'hora_fin' => '12:00:00',
                'precio_total' => 50.00,
                'estado' => 'confirmada',
            ],
            
            // Algunas reservas canceladas
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(13)->format('Y-m-d'),
                'hora_inicio' => '13:00:00',
                'hora_fin' => '14:00:00',
                'precio_total' => 25.00,
                'estado' => 'cancelada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(14)->format('Y-m-d'),
                'hora_inicio' => '15:00:00',
                'hora_fin' => '16:00:00',
                'precio_total' => 25.00,
                'estado' => 'cancelada',
            ],
            [
                'user_id' => $usuarios->random()->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => Carbon::now()->addDays(15)->format('Y-m-d'),
                'hora_inicio' => '17:00:00',
                'hora_fin' => '18:00:00',
                'precio_total' => 25.00,
                'estado' => 'cancelada',
            ],
            
            // Reserva para admin
            [
                'user_id' => $admin->id,
                'pista_id' => $pistas->random()->id,
                'fecha_reserva' => '2026-01-22',
                'hora_inicio' => '20:00:00',
                'hora_fin' => '21:00:00',
                'precio_total' => 25.00,
                'estado' => 'confirmada',
            ],
        ];

        foreach ($reservas as $reserva) {
            Reserva::create($reserva);
        }

        $this->command->info('✓ Creadas ' . count($reservas) . ' reservas de ejemplo');
    }
}
