<?php

namespace Database\Seeders;

use App\Models\usuarios;
use Illuminate\Database\Seeder;

class UsuariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        usuarios::create([
            'nombre' => 'Nemesio',
            'email' => 'nemesio@example.com',
            'password' => bcrypt('roberto1'),
            'superclass' => true
            ]);
        usuarios::factory(19)->create();
    }
}
