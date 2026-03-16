<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void {
        // seed the cities (FK)
        $this->call(VilleSeeder::class);

        // seed the students
        \App\Models\Etudiant::factory(100)->create();
        
        $this->command->info('Villes et 100 Étudiants créés avec succès!');
    }
}
