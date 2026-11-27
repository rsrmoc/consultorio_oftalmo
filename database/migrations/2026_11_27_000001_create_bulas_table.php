<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A bula pertence ao PRODUTO (9 primeiros dígitos do registro ANVISA),
        // então uma bula atende todas as apresentações e EANs daquele produto.
        Schema::create('bulas', function (Blueprint $table) {
            $table->id();
            $table->string('registro_produto', 9)->index();   // ex.: 100681096
            $table->enum('tipo', ['profissional', 'paciente']);
            $table->string('fonte', 100)->default('Anvisa - Bulário Eletrônico');
            $table->string('arquivo')->nullable();            // caminho do PDF no storage
            $table->string('hash_arquivo', 64)->nullable();    // sha256 do PDF
            $table->longText('texto_completo')->nullable();
            $table->json('secoes');                            // seções extraídas do texto
            $table->boolean('revisada')->default(false);       // conferida por farmacêutico/médico
            $table->timestamp('baixada_em')->nullable();
            $table->timestamps();

            $table->unique(['registro_produto', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulas');
    }
};
