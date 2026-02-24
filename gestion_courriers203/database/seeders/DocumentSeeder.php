<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Document;
use App\Models\Courrier;
use App\Models\Employer;
use Faker\Factory as Faker;

class DocumentSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $courriers = Courrier::all()->pluck('id');
        $employers = Employer::all()->pluck('id');

        for ($i = 0; $i < 30; $i++) {
            Document::create([
                'courrier_id' => $courriers->random(),
                'uploaded_by' => $employers->random(),
                'file_name' => $faker->word . '.pdf',
                'file_path' => 'documents/' . $faker->word . '.pdf',
                'file_type' => 'pdf',
            ]);
        }
    }
}

