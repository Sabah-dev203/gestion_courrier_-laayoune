<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'الموارد البشرية',
                'description' => 'إدارة شؤون الموظفين والتوظيف'
            ],
            [
                'name' => 'المالية',
                'description' => 'إدارة الميزانية والحسابات'
            ],
            [
                'name' => 'الشؤون القانونية',
                'description' => 'المستشارية القانونية والعقود'
            ],
            [
                'name' => 'تقنية المعلومات',
                'description' => 'دعم النظم والتطبيقات'
            ],
            [
                'name' => 'المراسلات',
                'description' => 'إدارة المراسلات الواردة والصادرة'
            ]
        ];

        foreach ($services as $service) {
            Service::create($service);
            $this->command->info("✅ Service '{$service['name']}' created");
        }
    }
}

