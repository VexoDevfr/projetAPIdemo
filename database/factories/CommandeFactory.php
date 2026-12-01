<?php

namespace Database\Factories;

use App\Models\Commande;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Produit>
 */
class CommandeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_client'=>fake()->randomElement(\App\Models\Client::pluck('id')),
            'id_produit'=>fake()->randomElement(\App\Models\Produit::pluck('id')),
            'quantite'=>fake()->randomNumber(5,false),
            'date'=>fake()->date(),
        ];
    }
}
