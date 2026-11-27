<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModeloLaudosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('modelo_laudos', function (Blueprint $table) {
            $table->id('cd_modelo_laudo');
            $table->string('nm_modelo');
            $table->string('cod_proc')->nullable();
            $table->string('nm_proc')->nullable();
            $table->string('ds_diag')->nullable();
            $table->string('cid')->nullable();
            $table->text('resumo')->nullable();
            $table->text('justificativa')->nullable();
            $table->unsignedBigInteger('cd_usuario')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('modelo_laudos');
    }
}
