<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAgendamentoPacienteToProntuarioOutroMedicTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prontuario_outro_medic', function (Blueprint $table) {
            $table->unsignedBigInteger('cd_agendamento')->nullable()->after('id');
            $table->unsignedBigInteger('cd_paciente')->nullable()->after('cd_agendamento');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prontuario_outro_medic', function (Blueprint $table) {
            $table->dropColumn(['cd_agendamento', 'cd_paciente']);
        });
    }
}
