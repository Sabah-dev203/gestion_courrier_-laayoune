<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // 🔴 تبدلات من user_id / users إلى employer_id / employers
            $table->foreignId('employer_id')
                  ->constrained('employers')
                  ->cascadeOnDelete();

            $table->foreignId('courrier_id')
                  ->nullable()
                  ->constrained('courriers')
                  ->nullOnDelete();

            $table->string('title');
            $table->text('message');

            $table->enum('type', ['retard', 'urgent', 'changement_statut']);

            $table->boolean('is_read')->default(false);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};
