<?php

namespace Database\Factories;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Faker\Factory;

class ProducteFactory extends Factory
{

    public function definition(): array
    {
        return [
            'sku' => fake(),
            'nom' => fake()->name(),
            'plataforma' => fake()->randomElement(Plataforma::cases()),
            'categoria_id' => Categoria::inRandomOrder()->first()->id,
            'preu_venda' => fake()->randomFloat(2,2,200)

        ];
    }
}
