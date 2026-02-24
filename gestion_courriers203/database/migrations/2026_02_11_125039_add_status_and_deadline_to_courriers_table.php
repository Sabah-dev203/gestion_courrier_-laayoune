<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('courriers', function (Blueprint $table) {
            // ✅ إضافة عمود الحالة المتقدمة - بعد subject (الموجود فجدولك)
            $table->enum('courrier_status', ['en_attente', 'en_cours', 'traite', 'retarde'])
                  ->default('en_attente')
                  ->after('subject');
            
            // ✅ إضافة عمود الموعد النهائي
            $table->date('deadline')
                  ->nullable()
                  ->after('courrier_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courriers', function (Blueprint $table) {
            $table->dropColumn(['courrier_status', 'deadline']);
        });
    }
};