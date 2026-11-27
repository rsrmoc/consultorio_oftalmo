<?php

namespace App\Services;

use App\Models\Bula;
use App\Models\MedicamentoBase;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class BulaImporter
{
    public function __construct(private BulaParser $parser)
    {
    }

    /**
     * Importa o PDF de bula de um medicamento identificado pelo EAN.
     * O PDF deve ser o arquivo oficial baixado do Bulário Eletrônico da ANVISA.
     */
    public function importar(string $ean, string $caminhoPdf): Bula
    {
        $medicamento = MedicamentoBase::porEan($ean);
        if (! $medicamento) {
            throw new RuntimeException("EAN {$ean} não encontrado na base de medicamentos.");
        }

        $registroProduto = $medicamento->registro_produto;
        if (! $registroProduto) {
            throw new RuntimeException("O medicamento do EAN {$ean} não tem registro ANVISA válido.");
        }

        $texto = $this->parser->textoDoPdf($caminhoPdf);
        if (mb_strlen(trim($texto)) < 200) {
            throw new RuntimeException(
                'Não foi possível extrair texto do PDF. Ele pode ser uma imagem escaneada (precisaria de OCR).'
            );
        }

        $resultado = $this->parser->separar($texto);
        $encontradas = count(array_filter($resultado['secoes']));
        if ($encontradas < 3) {
            throw new RuntimeException(
                "Só {$encontradas} seções foram reconhecidas. Confira se o PDF é uma bula no padrão ANVISA."
            );
        }

        $hash = hash_file('sha256', $caminhoPdf);
        $destino = "bulas/{$registroProduto}_{$resultado['tipo']}.pdf";
        Storage::put($destino, file_get_contents($caminhoPdf));

        return Bula::updateOrCreate(
            ['registro_produto' => $registroProduto, 'tipo' => $resultado['tipo']],
            [
                'fonte'          => 'Anvisa - Bulário Eletrônico',
                'arquivo'        => $destino,
                'hash_arquivo'   => $hash,
                'texto_completo' => $texto,
                'secoes'         => $resultado['secoes'],
                'revisada'       => false,   // nova versão volta a precisar de conferência
                'baixada_em'     => now(),
            ]
        );
    }
}
