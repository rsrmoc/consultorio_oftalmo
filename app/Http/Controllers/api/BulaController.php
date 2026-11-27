<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bula;
use App\Models\MedicamentoBase;
use App\Services\BulaImporter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class BulaController extends Controller
{
    /**
     * GET /api/medicamentos/{ean}/bula?tipo=profissional|paciente
     */
    public function show(Request $request, string $ean): JsonResponse
    {
        if (! preg_match('/^\d{8,14}$/', $ean)) {
            return $this->erro(422, 'EAN inválido. Informe de 8 a 14 dígitos.');
        }

        $medicamento = MedicamentoBase::porEan($ean);
        if (! $medicamento) {
            return $this->erro(404, 'Medicamento não encontrado para este EAN.', $ean);
        }

        $tipo = $request->query('tipo', 'profissional') === 'paciente' ? 'paciente' : 'profissional';

        // Usa o tipo pedido; se não houver, cai para o outro tipo de bula
        $bula = Bula::where('registro_produto', $medicamento->registro_produto)
            ->orderByRaw('tipo = ? DESC', [$tipo])
            ->first();

        $dadosMedicamento = [
            'produto'      => $medicamento->produto,
            'substancia'   => $medicamento->substancia,
            'laboratorio'  => $medicamento->laboratorio,
            'apresentacao' => $medicamento->apresentacao,
            'registro'     => $medicamento->registro,
        ];

        if (! $bula) {
            return response()->json([
                'ean'         => $ean,
                'medicamento' => $dadosMedicamento,
                'bula'        => null,
                'aviso'       => 'A bula deste medicamento ainda não foi importada. '
                               . 'Consulte o Bulário Eletrônico da ANVISA.',
            ], 404);
        }

        $s = $bula->secoes;

        return response()->json([
            'ean'         => $ean,
            'medicamento' => $dadosMedicamento,
            'bula'        => [
                'tipo'       => $bula->tipo,
                'fonte'      => $bula->fonte,
                'baixada_em' => optional($bula->baixada_em)->toIso8601String(),
                'revisada'   => $bula->revisada,
            ],
            'indicacao'   => $s['indicacao'] ?? null,
            'posologia'   => $s['posologia'] ?? null,
            'cuidados'    => [
                'contraindicacoes'          => $s['contraindicacoes'] ?? null,
                'advertencias_e_precaucoes' => $s['advertencias_e_precaucoes'] ?? null,
                // Na bula do paciente as interações ficam dentro de "advertências"
                'interacoes_medicamentosas' => $s['interacoes_medicamentosas'] ?? null,
                'armazenamento'             => $s['armazenamento'] ?? null,
                // Só existe na bula do paciente
                'esquecimento_de_dose'      => $s['esquecimento_de_dose'] ?? null,
                'superdose'                 => $s['superdose'] ?? null,
            ],
            'reacoes_adversas' => $s['reacoes_adversas'] ?? null,
            'aviso'       => $this->aviso($bula),
        ]);
    }

    /**
     * POST /api/medicamentos/{ean}/bula  (multipart, campo "pdf")
     * Envio do PDF oficial baixado do Bulário Eletrônico.
     */
    public function store(Request $request, string $ean, BulaImporter $importer): JsonResponse
    {
        $request->validate([
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        try {
            $bula = $importer->importar($ean, $request->file('pdf')->getRealPath());
        } catch (RuntimeException $e) {
            return $this->erro(422, $e->getMessage(), $ean);
        }

        return response()->json([
            'ean'              => $ean,
            'registro_produto' => $bula->registro_produto,
            'tipo'             => $bula->tipo,
            'secoes_encontradas' => array_keys(array_filter($bula->secoes)),
            'mensagem'         => 'Bula importada. Revise o conteúdo antes de liberar para uso clínico.',
        ], 201);
    }

    private function aviso(Bula $bula): string
    {
        $texto = 'Conteúdo extraído automaticamente da bula oficial e exibido apenas como apoio. '
               . 'Não substitui a avaliação do prescritor nem a leitura da bula completa.';

        if (! $bula->revisada) {
            $texto .= ' Esta bula ainda não foi conferida pela equipe da clínica.';
        }

        return $texto;
    }

    private function erro(int $status, string $mensagem, ?string $ean = null): JsonResponse
    {
        return response()->json(array_filter([
            'ean'  => $ean,
            'erro' => $mensagem,
        ]), $status);
    }
}
