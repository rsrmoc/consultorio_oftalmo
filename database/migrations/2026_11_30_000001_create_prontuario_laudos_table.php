<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Laudos adicionados no atendimento (o modelo de origem fica em laudos_medico).
        Schema::create('prontuario_laudos', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->integer('cd_agendamento')->index();
            $table->integer('cd_paciente')->index();
            $table->char('id_modelo', 36)->nullable();
            $table->string('titulo', 255);
            $table->longText('conteudo');
            $table->string('observacao', 500)->nullable();
            $table->boolean('sn_exibir_nome')->default(false);
            $table->string('cd_usuario', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prontuario_laudos');
    }
};
