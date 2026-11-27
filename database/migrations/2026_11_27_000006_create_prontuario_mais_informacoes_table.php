<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bloco "Mais informações" da conduta: texto livre (HTML do editor), um registro por atendimento.
        Schema::create('prontuario_mais_informacoes', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->integer('cd_agendamento')->unique();
            $table->integer('cd_paciente')->index();
            $table->longText('conteudo')->nullable();
            $table->string('cd_usuario', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prontuario_mais_informacoes');
    }
};
