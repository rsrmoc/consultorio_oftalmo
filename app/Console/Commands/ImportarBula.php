<?php

namespace App\Console\Commands;

use App\Services\BulaImporter;
use Illuminate\Console\Command;
use RuntimeException;

class ImportarBula extends Command
{
    protected $signature = 'bula:importar
                            {ean : Código EAN de uma das apresentações do medicamento}
                            {pdf : Caminho do PDF da bula baixado do Bulário Eletrônico}';

    protected $description = 'Importa o PDF de uma bula e separa as seções para a API';

    public function handle(BulaImporter $importer): int
    {
        $pdf = $this->argument('pdf');
        if (! is_file($pdf)) {
            $this->error("Arquivo não encontrado: {$pdf}");
            return self::FAILURE;
        }

        try {
            $bula = $importer->importar($this->argument('ean'), $pdf);
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        $this->info("Bula {$bula->tipo} importada para o produto {$bula->registro_produto}.");
        $this->table(
            ['Seção', 'Encontrada', 'Tamanho'],
            collect($bula->secoes)->map(fn ($texto, $secao) => [
                $secao,
                $texto ? 'sim' : 'NÃO',
                $texto ? mb_strlen($texto) . ' caracteres' : '-',
            ])->values()->all()
        );

        return self::SUCCESS;
    }
}
