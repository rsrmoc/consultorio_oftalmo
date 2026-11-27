<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Receita de óculos: um registro por atendimento.
        Schema::create('prontuario_receita_oculos', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->integer('cd_agendamento')->unique();
            $table->integer('cd_paciente')->index();

            foreach (['od', 'oe'] as $olho) {
                $table->string('esferico_' . $olho, 20)->nullable();
                $table->string('cilindrico_' . $olho, 20)->nullable();
                $table->string('eixo_' . $olho, 20)->nullable();
                $table->string('dp_' . $olho, 20)->nullable();
                $table->string('adicao_' . $olho, 20)->nullable();
                $table->string('vertice_' . $olho, 20)->nullable();
                $table->string('prisma_' . $olho, 20)->nullable();
                $table->string('base_' . $olho, 20)->nullable();
            }

            $table->boolean('sn_dist_vertice')->default(false);
            $table->boolean('sn_prismaticas')->default(false);
            $table->string('materia_prima', 50)->nullable();
            $table->string('tratamento', 50)->nullable();
            $table->string('tipo_lente', 50)->nullable();
            $table->text('instrucoes')->nullable();
            $table->string('cd_usuario', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prontuario_receita_oculos');
    }
};
