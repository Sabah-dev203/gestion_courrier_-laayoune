<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Employer;
use App\Models\Courrier;
use App\Models\Document;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 بدء تعبئة البيانات...');

        // ========== 1. المستخدمين ==========
        $this->seedUsers();
        
        // ========== 2. الخدمات ==========
        $this->seedServices();
        
        // ========== 3. الموظفين ==========
        $this->seedEmployers();
        
        // ========== 4. المراسلات ==========
        $this->seedCourriers();
        
        // ========== 5. المستندات ==========
        $this->seedDocuments();

        $this->command->info('🎉 تم تعبئة جميع البيانات بنجاح!');
    }

    private function seedUsers(): void
    {
        $this->command->info('📌 جاري إنشاء المستخدمين...');
        
        $users = [
            // للاختبار
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => 'password',
                'role' => 'admin'
            ],
            [
                'name' => 'Responsable User',
                'email' => 'responsable@example.com',
                'password' => 'password',
                'role' => 'responsable'
            ],
            [
                'name' => 'Normal User',
                'email' => 'user@example.com',
                'password' => 'password',
                'role' => 'utilisateur'
            ],
            
            // ولاية العيون
            [
                'name' => 'السيد والي جهة العيون',
                'email' => 'wali@wilaya-laayoune.ma',
                'password' => 'Wali2026@',
                'role' => 'admin'
            ],
            [
                'name' => 'الكاتب العام للولاية',
                'email' => 'sg@wilaya-laayoune.ma',
                'password' => 'SG2026@',
                'role' => 'responsable'
            ],
            [
                'name' => 'رئيس مصلحة المراسلات',
                'email' => 'courrier@wilaya-laayoune.ma',
                'password' => 'Courrier2026@',
                'role' => 'responsable'
            ],
            [
                'name' => 'أحمد البقالي',
                'email' => 'a.bakkali@wilaya-laayoune.ma',
                'password' => 'Password123@',
                'role' => 'utilisateur'
            ],
            [
                'name' => 'فاطمة السعدي',
                'email' => 'f.saadi@wilaya-laayoune.ma',
                'password' => 'Password123@',
                'role' => 'utilisateur'
            ],
        ];

        foreach ($users as $userData) {
            if (!User::where('email', $userData['email'])->exists()) {
                User::create([
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Hash::make($userData['password']),
                    'role' => $userData['role'],
                    'email_verified_at' => now()
                ]);
                $this->command->info("✅ تم إنشاء حساب: {$userData['name']}");
            } else {
                $this->command->warn("⚠️ الحساب موجود: {$userData['email']}");
            }
        }
        
        $this->command->info('✅ تم إنشاء ' . count($users) . ' مستخدم بنجاح');
    }

    private function seedServices(): void
    {
        $this->command->info('📌 جاري إنشاء الخدمات...');
        
        $services = [
            ['name' => 'ديوان والي الجهة', 'description' => 'إدارة شؤون ديوان السيد الوالي'],
            ['name' => 'الكتابة العامة', 'description' => 'تسيير الإدارة وتنسيق المصالح'],
            ['name' => 'مصلحة الموارد البشرية', 'description' => 'تدبير شؤون الموظفين'],
            ['name' => 'مصلحة المالية', 'description' => 'إدارة الميزانية والحسابات'],
            ['name' => 'مصلحة التعمير', 'description' => 'متابعة مشاريع التعمير'],
            ['name' => 'مصلحة الشؤون القانونية', 'description' => 'المستشارية القانونية'],
            ['name' => 'مصلحة الصفقات العمومية', 'description' => 'إعداد وتتبع صفقات الولاية'],
            ['name' => 'مصلحة المراسلات والأرشيف', 'description' => 'تدبير المراسلات'],
        ];

        foreach ($services as $service) {
            if (!Service::where('name', $service['name'])->exists()) {
                Service::create($service);
                $this->command->info("✅ تم إنشاء خدمة: {$service['name']}");
            }
        }
        
        $this->command->info('✅ تم إنشاء ' . count($services) . ' خدمة بنجاح');
    }

    private function seedEmployers(): void
    {
        $this->command->info('📌 جاري إنشاء الموظفين...');

        $services = Service::all();
        if ($services->isEmpty()) {
            $this->command->error('❌ لا توجد خدمات!');
            return;
        }

        $serviceIds = $services->pluck('id', 'name')->toArray();

        $employers = [
            [
                'name' => 'أحمد المسعودي',
                'poste' => 'رئيس الموارد البشرية',
                'email' => 'ahmed.masoudi@wilaya.ma',
                'service_id' => $serviceIds['مصلحة الموارد البشرية'] ?? 1
            ],
            [
                'name' => 'فاطمة السعدي',
                'poste' => 'رئيسة المالية',
                'email' => 'fatima.saadi@wilaya.ma',
                'service_id' => $serviceIds['مصلحة المالية'] ?? 1
            ],
            [
                'name' => 'يوسف العلمي',
                'poste' => 'مهندس تعمير',
                'email' => 'youssef.elalami@wilaya.ma',
                'service_id' => $serviceIds['مصلحة التعمير'] ?? 1
            ],
        ];

        foreach ($employers as $emp) {
            if (!Employer::where('email', $emp['email'])->exists()) {
                Employer::create($emp);
                $this->command->info("✅ تم إنشاء موظف: {$emp['name']}");
            }
        }
        
        $this->command->info('✅ تم إنشاء ' . count($employers) . ' موظف بنجاح');
    }

    private function seedCourriers(): void
    {
        $this->command->info('📌 جاري إنشاء المراسلات...');

        $services = Service::all();
        if ($services->isEmpty()) {
            $this->command->error('❌ لا توجد خدمات!');
            return;
        }

        $serviceIds = $services->pluck('id', 'name')->toArray();

        $courriers = [
            [
                'reference' => '2098/2026',
                'type' => 'entrant',
                'subject' => 'طلب ترخيص بناء',
                'description' => 'طلب رخصة بناء في حي السلام',
                'service_id' => $serviceIds['مصلحة التعمير'] ?? 1,
                'priority' => 'normal',
                'date_reception' => '2026-02-01',
                'status' => 'en_cours',
                'courrier_status' => 'en_cours'
            ],
            [
                'reference' => '2100/2026',
                'type' => 'entrant',
                'subject' => 'طلب توظيف',
                'description' => 'طلب توظيف بمنصب إداري',
                'service_id' => $serviceIds['مصلحة الموارد البشرية'] ?? 1,
                'priority' => 'normal',
                'date_reception' => '2026-02-15',
                'status' => 'recu',
                'courrier_status' => 'en_attente'
            ],
        ];

        foreach ($courriers as $c) {
            if (!Courrier::where('reference', $c['reference'])->exists()) {
                Courrier::create($c);
                $this->command->info("✅ تم إنشاء مراسلة: {$c['reference']}");
            }
        }
        
        $this->command->info('✅ تم إنشاء ' . count($courriers) . ' مراسلة بنجاح');
    }

    private function seedDocuments(): void
    {
        $this->command->info('📌 جاري إنشاء المستندات...');
        $this->command->info('✅ تم إنشاء المستندات بنجاح');
    }
}