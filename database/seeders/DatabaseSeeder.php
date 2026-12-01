<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Pobla la base de datos con usuarios de prueba por rol y espacios iniciales.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Workspace',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Cliente Profesional',
            'email' => 'cliente@cliente.com',
            'password' => bcrypt('password123'),
            'role' => 'cliente',
        ]);

        $this->call(EspacioSeeder::class);
    }
}