<?php

namespace Database\Seeders;

use App\Models\Employer;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class EmployerSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $services = Service::all()->pluck('id');

        if ($services->isEmpty()) {
            $this->command->warn('⚠️ شغل ServiceSeeder أولاً');
            return;
        }

        for ($i = 0; $i < 10; $i++) {
            Employer::create([
                'name' => $faker->firstName . ' ' . $faker->lastName,
                'poste' => $faker->jobTitle,
                'email' => $faker->unique()->email,
                'telephone' => $faker->phoneNumber,
                'adresse' => $faker->address,
                'service_id' => $services->random(),
            ]);
        }

        $this->command->info('✅ 10 موظفين تم إنشاؤهم');
    }
}