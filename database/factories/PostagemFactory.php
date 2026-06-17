<?php

namespace Database\Factories;

use App\Models\Postagem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Postagem>
 */
class PostagemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(), 
            'autor' => $this->faker->name(), 
            'titulo' => $this->faker->sentence(),
            'texto' => $this->faker->paragraph(),
        ];
    }
}
