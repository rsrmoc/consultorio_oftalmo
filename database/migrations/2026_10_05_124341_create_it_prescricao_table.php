<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItPrescricaoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('it_prescricao', function (Blueprint $table) {
            $table->id('cd_it_prescricao');
            $table->string('nm_item');
            $table->unsignedBigInteger('cd_local')->nullable();
            $table->string('sn_ativo', 1)->default('S');
            $table->integer('ordem')->default(0);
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
        Schema::dropIfExists('it_prescricao');
    }
}
