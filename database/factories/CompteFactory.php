<?php

namespace Database\Factories;

use App\Models\Compte;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompteFactory extends Factory
{
    protected $model = Compte::class;

    public function definition(): array
    {
            return [
    'id' => (string) Str::uuid(),
    'client_id' => null, 
    'numero_compte' => 'CPT-' . $this->faker->unique()->numberBetween(100000, 999999),
    'type' => $this->faker->randomElement(['epargne', 'cheque']),
    'date_creation' => now(),
    'statut' => 'actif',
];
    }
}
