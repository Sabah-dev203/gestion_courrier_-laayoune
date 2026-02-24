<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\Courrier;
use App\Models\Employer;
use Faker\Factory as Faker;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $courriers = Courrier::all()->pluck('id');
        $employers = Employer::all()->pluck('id');

        for ($i = 0; $i < 50; $i++) {
            Notification::create([
                'employer_id' => $employers->random(),
                'courrier_id' => $faker->optional()->randomElement($courriers->toArray()),
                'title' => $faker->sentence(3),
                'message' => $faker->paragraph,
                'type' => $faker->randomElement(['retard', 'urgent', 'changement_statut']),
                'is_read' => $faker->boolean(30),
            ]);
        }
    }
}


