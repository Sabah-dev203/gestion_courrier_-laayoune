<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Courrier;
use App\Models\Service;
use App\Models\Employer;
use Faker\Factory as Faker;

class CourrierSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        $services = Service::all()->pluck('id');
        $employers = Employer::all()->pluck('id');

        // التأكد من وجود خدمات وموظفين
        if ($services->isEmpty() || $employers->isEmpty()) {
            $this->command->error('❌ شغل ServiceSeeder و EmployerSeeder أولاً!');
            return;
        }

        for ($i = 0; $i < 20; $i++) {
            // توليد تاريخ عشوائي للاستقبال
            $dateReception = $faker->dateTimeBetween('-30 days', 'now');
            
            // تحديد deadline بعد 3-10 أيام من تاريخ الاستقبال
            $deadline = clone $dateReception;
            $deadline->modify('+' . rand(3, 10) . ' days');
            
            // تحديد courrier_status بناءً على مقارنة deadline مع التاريخ الحالي
            $now = now();
            $courrierStatus = 'en_attente'; // افتراضي
            
            if ($dateReception < $now) {
                if ($deadline < $now) {
                    $courrierStatus = 'retarde'; // ✅ متأخرة
                } else {
                    $courrierStatus = 'en_cours'; // ✅ قيد المعالجة
                }
            }
            
            // أحياناً نجعلها منجزة
            if ($i % 5 == 0) {
                $courrierStatus = 'traite'; // ✅ منجزة
            }

            Courrier::create([
                'reference' => 'REF-' . strtoupper($faker->unique()->bothify('????-####')),
                'type' => $faker->randomElement(['entrant', 'sortant']),
                'subject' => $faker->sentence(5),
                'description' => $faker->paragraph,
                'service_id' => $services->random(),
                'employer_id' => $employers->random(),
                'status' => $faker->randomElement(['recu', 'en_cours', 'traite', 'archive']),
                'courrier_status' => $courrierStatus,
                'priority' => $faker->randomElement(['urgent', 'normal']),
                'date_reception' => $dateReception->format('Y-m-d'),
                // ✅ الحل هنا - استعمال ?-> باش تتحققي من null
                'date_envoi' => $faker->optional()->dateTimeBetween('-20 days', 'now')?->format('Y-m-d'),
                'date_limite' => $deadline->format('Y-m-d'),
                'deadline' => $deadline->format('Y-m-d'),
                'date_traitement' => $faker->optional()->dateTimeBetween('-15 days', 'now')?->format('Y-m-d'),
            ]);
        }
        
        $this->command->info('✅ 20 مراسلة تم إنشاؤها بنجاح!');
    }
}
