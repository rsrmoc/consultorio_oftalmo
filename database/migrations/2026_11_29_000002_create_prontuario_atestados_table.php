<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bloco "Atestados / Declarações" da conduta: um registro por atendimento.
        Schema::create('prontuario_atestados', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->integer('cd_agendamento')->unique();
            $table->integer('cd_paciente')->index();

            // Atestado de afastamento
            $table->boolean('sn_afastamento')->default(false);
            $table->date('afast_data')->nullable();
            $table->string('afast_cpf', 14)->nullable();
            $table->string('afast_periodo', 100)->nullable();
            $table->string('afast_cd_cid', 10)->nullable();
            $table->string('afast_ds_cid', 512)->nullable();
            $table->string('afast_locais', 255)->nullable(); // JSON: ["Escola","Faculdade"]

            // Declaração de comparecimento (horários também usados pela declaração de acompanhante)
            $table->boolean('sn_comparecimento')->default(false);
            $table->date('comp_data')->nullable();
            $table->string('comp_chegada', 5)->nullable();
            $table->string('comp_saida', 5)->nullable();

            // Declaração para acompanhante
            $table->boolean('sn_acompanhante')->default(false);
            $table->date('acomp_data')->nullable();
            $table->string('acomp_nome', 255)->nullable();
            $table->string('acomp_cpf', 14)->nullable();

            $table->text('mais_informacoes')->nullable();
            $table->string('cd_usuario', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prontuario_atestados');
    }
};
