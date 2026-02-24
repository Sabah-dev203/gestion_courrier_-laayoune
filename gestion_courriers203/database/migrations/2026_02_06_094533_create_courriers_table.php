<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('courriers', function (Blueprint $table) {
            $table->id();

            $table->string('reference')->unique();
            $table->enum('type', ['entrant', 'sortant']);
            $table->string('subject');
            $table->text('description')->nullable();

            $table->foreignId('service_id')
            
                  ->constrained('services')
                  ->cascadeOnDelete();

            $table->foreignId('employer_id')
                  ->nullable()
                  ->constrained('employers')
                  ->nullOnDelete();

            $table->enum('status', ['recu', 'en_cours', 'traite', 'archive'])
                  ->default('recu');

            $table->enum('priority', ['urgent', 'normal'])
                  ->default('normal');

            $table->date('date_reception')->nullable();
            $table->date('date_envoi')->nullable();
            $table->date('date_limite')->nullable();
            $table->date('date_traitement')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('courriers');
    }
};
