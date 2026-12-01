<?php

namespace Database\Factories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Produit>
 */
class ProduitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom'=>fake()->word(),
            'description'=>fake()->sentence(),
            'lien_image'=>fake()->imageUrl(),
            'prix'=>fake()->randomFloat(2,1,100),
            'tva'=>0.2,
        ];
    }
}
