<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Prescrição de lentes de contato (gelatinosa e/ou rígida): um registro por atendimento.
        Schema::create('prontuario_lentes_contato', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->integer('cd_agendamento')->unique();
            $table->integer('cd_paciente')->index();

            $table->boolean('sn_gelatinosa')->default(false);
            $table->boolean('sn_rigida')->default(false);

            foreach (['od', 'oe'] as $olho) {
                // Gelatinosa
                $table->string('gel_esferico_' . $olho, 20)->nullable();
                $table->string('gel_cilindrico_' . $olho, 20)->nullable();
                $table->string('gel_eixo_' . $olho, 20)->nullable();
                $table->string('gel_adicao_' . $olho, 20)->nullable();
                $table->string('gel_av_' . $olho, 20)->nullable();
                // Rígida
                $table->string('rig_modelo_' . $olho, 100)->nullable();
                $table->string('rig_curva_base_' . $olho, 20)->nullable();
                $table->string('rig_diametro_' . $olho, 20)->nullable();
                $table->string('rig_grau_' . $olho, 20)->nullable();
                $table->string('rig_fabricante_' . $olho, 100)->nullable();
                $table->string('rig_av_' . $olho, 20)->nullable();
            }

            $table->string('gel_marca', 255)->nullable();
            $table->text('gel_orientacao')->nullable();
            $table->text('rig_orientacao')->nullable();
            $table->string('cd_usuario', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prontuario_lentes_contato');
    }
};
