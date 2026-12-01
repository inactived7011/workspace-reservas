<?php

namespace Database\Seeders;

use App\Models\Espacio;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Pobla la base de datos con usuarios por rol, espacios iniciales y reservas de ejemplo.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Workspace',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $cliente = User::factory()->create([
            'name' => 'Cliente Profesional',
            'email' => 'cliente@cliente.com',
            'password' => bcrypt('password123'),
            'role' => 'cliente',
        ]);

        $this->call(EspacioSeeder::class);

        $espacios = Espacio::orderBy('id')->take(2)->get();

        if ($espacios->count() >= 2) {
            Reserva::create([
                'user_id' => $cliente->id,
                'espacio_id' => $espacios[0]->id,
                'fecha' => now()->addDay()->format('Y-m-d'),
                'hora_inicio' => '09:00',
                'hora_fin' => '12:00',
                'total' => round(3 * (float) $espacios[0]->precio_hora, 2),
                'estado' => 'Confirmada',
            ]);

            Reserva::create([
                'user_id' => $cliente->id,
                'espacio_id' => $espacios[1]->id,
                'fecha' => now()->addDays(2)->format('Y-m-d'),
                'hora_inicio' => '14:00',
                'hora_fin' => '17:00',
                'total' => round(3 * (float) $espacios[1]->precio_hora, 2),
                'estado' => 'Confirmada',
            ]);
        }
    }
}