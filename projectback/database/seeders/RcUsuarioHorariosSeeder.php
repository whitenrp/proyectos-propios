<?php

namespace Database\Seeders;

use App\Models\horarios;
use App\Models\usuarios;
use Illuminate\Database\Seeder;

class RcUsuarioHorariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $horarios = horarios::all();

        usuarios::all()->each(function ($usuario) use ($horarios) {
            $usuario->horarios()->attach(
                $horarios->random(2)->pluck('id')->toArray(),
                ['activo' => true]
            );
        });
    }
}
