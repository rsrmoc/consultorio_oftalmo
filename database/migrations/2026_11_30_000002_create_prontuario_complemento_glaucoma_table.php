<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Complemento de glaucoma: um registro por atendimento.
        Schema::create('prontuario_complemento_glaucoma', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->integer('cd_agendamento')->unique();
            $table->integer('cd_paciente')->index();
            // Lista de linhas: medicamento, mes1, mes2, mes3, posologia, olho
            $table->text('medicamentos')->nullable();
            $table->text('anamnese')->nullable();
            $table->boolean('sn_tratamento_previo')->nullable();
            $table->text('relato_tratamento')->nullable();
            $table->boolean('sn_incapaz')->nullable();
            $table->string('cd_usuario', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prontuario_complemento_glaucoma');
    }
};
