<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('historiques', function (Blueprint $table) {
            $table->id();

            $table->foreignId('courrier_id')
                  ->constrained('courriers')
                  ->cascadeOnDelete();

            // 🔴 تبدلات من user_id / users إلى employer_id / employers
            $table->foreignId('employer_id')
                  ->constrained('employers')
                  ->cascadeOnDelete();

            $table->string('action');
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->text('commentaire')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('historiques');
    }
};
