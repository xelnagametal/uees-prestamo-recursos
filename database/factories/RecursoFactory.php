<?php

namespace Database\Factories;

use App\Models\Recurso;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recurso>
 */
class RecursoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->word(),
            'descripcion' => $this->faker->sentence(),
            'estado' => $this->faker->randomElement(['disponible', 'prestado', 'mantenimiento']),
            'categoria_id' => $this->faker->numberBetween(1, 5),
        ];
    }
}
