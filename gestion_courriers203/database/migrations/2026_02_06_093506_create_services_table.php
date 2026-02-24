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
    Schema::create('services', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
    $table->string('description')->nullable(); // => hna 7id after('name')php artisan db:seed --class=ServiceSeeder

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
