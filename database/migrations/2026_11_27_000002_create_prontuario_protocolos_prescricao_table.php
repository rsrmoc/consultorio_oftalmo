<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Protocolo = modelo de prescrição padrão, criado a partir dos medicamentos prescritos.
        Schema::create('prontuario_protocolos_prescricao', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('nome', 255);
            $table->enum('privacidade', ['privado', 'clinica'])->default('privado');
            $table->string('cd_usuario', 50)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('prontuario_protocolos_prescricao_itens', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('id_protocolo')
                ->constrained('prontuario_protocolos_prescricao')
                ->cascadeOnDelete();
            $table->unsignedInteger('id_medicamento')->nullable();
            $table->string('titulo', 500);
            $table->string('produto', 255)->nullable();
            $table->string('laboratorio', 255)->nullable();
            $table->string('apresentacao', 500)->nullable();
            $table->string('forma', 255)->nullable();
            $table->boolean('oftalmologico')->default(false);
            $table->boolean('antimicrobiano')->default(false);
            $table->boolean('controle_especial')->default(false);
            $table->string('olho', 10)->nullable();
            $table->boolean('informar_olho')->default(false);
            $table->string('via', 50)->nullable();
            $table->string('dose', 100)->nullable();
            $table->string('frequencia', 100)->nullable();
            $table->string('duracao', 100)->nullable();
            $table->string('quantidade', 100)->nullable();
            $table->text('orientacao_paciente')->nullable();
            $table->unsignedInteger('ordem')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prontuario_protocolos_prescricao_itens');
        Schema::dropIfExists('prontuario_protocolos_prescricao');
    }
};
