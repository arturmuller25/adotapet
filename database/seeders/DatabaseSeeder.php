<?php

namespace Database\Seeders;

use App\Models\Pet;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Pet::create(['nome' => 'Thor', 'especie' => 'Cachorro', 'idade_meses' => 14, 'disponivel' => true]);
        Pet::create(['nome' => 'Mia', 'especie' => 'Gato', 'idade_meses' => 8, 'disponivel' => true]);
        Pet::create(['nome' => 'Bolinha', 'especie' => 'Cachorro', 'idade_meses' => 36, 'disponivel' => false]);
    }
}
