<?php

namespace Database\Factories;

use App\Models\horarios;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<horarios>
 */
class horariosFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = horarios::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //$table->id();
            'nombre' => $this->faker->name(),
            'hora_entrada' => $this->faker->time('H:i:s'),
            'hora_salida' => $this->faker->time('H:i:s'),
        ];
    }
}
