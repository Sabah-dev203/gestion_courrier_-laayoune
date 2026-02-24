<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Historique;
use App\Models\Courrier;
use App\Models\Employer;
use Faker\Factory as Faker;

class HistoriqueSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $courriers = Courrier::all()->pluck('id');
        $employers = Employer::all()->pluck('id');

        for ($i = 0; $i < 40; $i++) {
            Historique::create([
                'courrier_id' => $courriers->random(),
                'employer_id' => $employers->random(),
                'action' => $faker->randomElement(['création', 'modification', 'suppression', 'changement statut']),
                'old_value' => $faker->optional()->sentence,
                'new_value' => $faker->optional()->sentence,
                'commentaire' => $faker->optional()->sentence,
            ]);
        }
    }
}

