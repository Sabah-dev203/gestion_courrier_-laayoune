<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('courrier_id')
                  ->constrained('courriers')
                  ->cascadeOnDelete();

            // 🔴 تبدلات من users إلى employers
            $table->foreignId('uploaded_by')
                  ->constrained('employers')
                  ->cascadeOnDelete();

            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('documents');
    }
};
