<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Compte;

class CompteSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::all();

        foreach ($clients as $client) {
            Compte::factory()->create([
                'client_id' => $client->id,
            ]);
        }
    }
}
