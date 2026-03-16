<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VilleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run() {
        $villes = ['Montréal', 'Laval', 'Québec', 'Sherbrooke', 'Longueuil', 'Trois-Rivières', 'Chicoutimi', 'Gatineau', 'Saint-Jérôme', 'Lévis', 'Brossard', 'Drummondville', 'Granby', 'Saint-Hyacinthe', 'Mirabel'];
        foreach($villes as $v) { \App\Models\Ville::create(['nom' => $v]); }
    }
}
