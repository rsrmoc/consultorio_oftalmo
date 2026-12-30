<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * "Tratamento da lente" da receita de óculos passou a aceitar várias opções,
 * gravadas separadas por vírgula ("Antirreflexo, Antirrisco"); 50 caracteres não comportam todas.
 */
class AlterTratamentoProntuarioReceitaOculosTable extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE prontuario_receita_oculos MODIFY tratamento VARCHAR(255) NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE prontuario_receita_oculos MODIFY tratamento VARCHAR(50) NULL');
    }
}
