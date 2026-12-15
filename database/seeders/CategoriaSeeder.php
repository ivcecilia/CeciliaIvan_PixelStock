<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Videojocs',
            'Consoles',
            'CosesValiosesMoltChules',
            'Merch',
        ];

        foreach ($categories as $nom) {
            Categoria::create(['nom' => $nom]);
        }
    }
}
