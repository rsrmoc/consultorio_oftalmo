<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Orientações ao paciente adicionadas no atendimento (o modelo de origem fica em orientacoes_paciente).
        Schema::create('prontuario_orientacoes_paciente', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->integer('cd_agendamento')->index();
            $table->integer('cd_paciente')->index();
            $table->char('id_modelo', 36)->nullable();
            $table->string('titulo', 255);
            $table->longText('conteudo');
            $table->unsignedSmallInteger('pagina')->default(1);
            $table->string('cd_usuario', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prontuario_orientacoes_paciente');
    }
};
