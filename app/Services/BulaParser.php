<?php

namespace App\Services;

use Smalot\PdfParser\Parser as PdfParser;

/**
 * Separa as seções de uma bula no padrão da ANVISA (RDC 47/2009).
 *
 * Bula profissional: seções numeradas de 1 a 10 ("4. CONTRAINDICAÇÕES"...).
 * Bula do paciente: perguntas numeradas ("3. QUANDO NÃO DEVO USAR ESTE MEDICAMENTO?").
 */
class BulaParser
{
    /** Títulos da bula profissional => chave interna */
    private const PROFISSIONAL = [
        'indicacao'                 => 'INDICA[ÇC][ÕO]ES',
        'resultados_eficacia'       => 'RESULTADOS\s+DE\s+EFIC[ÁA]CIA',
        'caracteristicas'           => 'CARACTER[ÍI]STICAS\s+FARMACOL[ÓO]GICAS',
        'contraindicacoes'          => 'CONTRA-?\s*INDICA[ÇC][ÕO]ES',
        'advertencias_e_precaucoes' => 'ADVERT[ÊE]NCIAS\s+E\s+PRECAU[ÇC][ÕO]ES',
        'interacoes_medicamentosas' => 'INTERA[ÇC][ÕO]ES\s+MEDICAMENTOSAS',
        'armazenamento'             => 'CUIDADOS\s+DE\s+ARMAZENAMENTO(?:\s+DO\s+MEDICAMENTO)?',
        'posologia'                 => 'POSOLOGIA\s+E\s+MODO\s+DE\s+USAR',
        'reacoes_adversas'          => 'REA[ÇC][ÕO]ES\s+ADVERSAS',
        'superdose'                 => 'SUPERDOSE',
    ];

    /** Perguntas da bula do paciente => chave interna */
    private const PACIENTE = [
        'indicacao'                 => 'PARA\s+QU[EÊ]\s+ESTE\s+MEDICAMENTO\s+[ÉE]\s+INDICADO\??',
        'como_funciona'             => 'COMO\s+ESTE\s+MEDICAMENTO\s+FUNCIONA\??',
        'contraindicacoes'          => 'QUANDO\s+N[ÃA]O\s+DEVO\s+USAR\s+ESTE\s+MEDICAMENTO\??',
        'advertencias_e_precaucoes' => 'O\s+QUE\s+DEVO\s+SABER\s+ANTES\s+DE\s+USAR\s+ESTE\s+MEDICAMENTO\??',
        'armazenamento'             => 'ONDE,?\s+COMO\s+E\s+POR\s+QUANTO\s+TEMPO\s+POSSO\s+GUARDAR\s+ESTE\s+MEDICAMENTO\??',
        'posologia'                 => 'COMO\s+DEVO\s+USAR\s+ESTE\s+MEDICAMENTO\??',
        'esquecimento_de_dose'      => 'O\s+QUE\s+DEVO\s+FAZER\s+QUANDO\s+EU\s+ME\s+ESQUECER\s+DE\s+USAR\s+ESTE\s+MEDICAMENTO\??',
        'reacoes_adversas'          => 'QUAIS\s+OS\s+MALES\s+QUE\s+ESTE\s+MEDICAMENTO\s+PODE\s+(?:ME\s+)?CAUSAR\??',
        'superdose'                 => 'O\s+QUE\s+FAZER\s+SE\s+ALGU[ÉE]M\s+USAR\s+UMA\s+QUANTIDADE\s+MAIOR\s+DO\s+QUE\s+A\s+INDICADA\s+DESTE\s+MEDICAMENTO\??',
    ];

    /** Onde o conteúdo clínico termina */
    private const FIM = '(?:III\s*[-–]\s*)?DIZERES\s+LEGAIS';

    public function textoDoPdf(string $caminhoPdf): string
    {
        $pdf = (new PdfParser())->parseFile($caminhoPdf);

        return $pdf->getText();
    }

    /**
     * @return array{tipo: string, secoes: array<string, string|null>}
     */
    public function separar(string $texto): array
    {
        $texto = $this->normalizar($texto);

        $paciente = $this->localizar($texto, self::PACIENTE);
        $profissional = $this->localizar($texto, self::PROFISSIONAL);

        // O formato com mais títulos encontrados define o tipo da bula
        if (count($paciente) > count($profissional)) {
            $tipo = 'paciente';
            $achados = $paciente;
            $chaves = array_keys(self::PACIENTE);
        } else {
            $tipo = 'profissional';
            $achados = $profissional;
            $chaves = array_keys(self::PROFISSIONAL);
        }

        $fim = preg_match('/' . self::FIM . '/iu', $texto, $m, PREG_OFFSET_CAPTURE)
            ? $m[0][1] : strlen($texto);

        // Ordena por posição para recortar cada seção até o início da seguinte
        uasort($achados, fn ($a, $b) => $a['inicio'] <=> $b['inicio']);
        $posicoes = array_values($achados);
        $nomes = array_keys($achados);

        $secoes = array_fill_keys($chaves, null);
        foreach ($nomes as $i => $nome) {
            $de = $posicoes[$i]['fim_titulo'];
            $ate = $posicoes[$i + 1]['inicio'] ?? $fim;
            if ($ate > $fim && $de < $fim) {
                $ate = $fim;
            }
            $conteudo = trim(substr($texto, $de, max(0, $ate - $de)));
            $secoes[$nome] = $conteudo !== '' ? $conteudo : null;
        }

        return ['tipo' => $tipo, 'secoes' => $secoes];
    }

    /** Procura cada título no início de uma linha, na ordem prevista. */
    private function localizar(string $texto, array $titulos): array
    {
        $achados = [];
        $apos = 0;

        foreach ($titulos as $chave => $rx) {
            $padrao = '/^[ \t]*(?:\d{1,2}\s*[.\-)]\s*)?' . $rx . '[ \t]*:?[ \t]*$/imu';
            if (! preg_match_all($padrao, $texto, $m, PREG_OFFSET_CAPTURE)) {
                // Alguns PDFs colam o título no início do parágrafo
                $padrao = '/^[ \t]*\d{1,2}\s*[.\-)]\s*' . $rx . '/imu';
                if (! preg_match_all($padrao, $texto, $m, PREG_OFFSET_CAPTURE)) {
                    continue;
                }
            }
            foreach ($m[0] as [$trecho, $pos]) {
                if ($pos >= $apos) {
                    $achados[$chave] = ['inicio' => $pos, 'fim_titulo' => $pos + strlen($trecho)];
                    $apos = $pos + strlen($trecho);
                    break;
                }
            }
        }

        return $achados;
    }

    private function normalizar(string $texto): string
    {
        $texto = str_replace(["\r\n", "\r", "\u{00A0}", "\t"], ["\n", "\n", ' ', ' '], $texto);
        $texto = preg_replace('/(\p{L})-\n(\p{Ll})/u', '$1$2', $texto);   // palavra hifenizada na quebra
        $texto = preg_replace('/[ ]{2,}/', ' ', $texto);
        $texto = preg_replace('/\n[ ]+/', "\n", $texto);
        $texto = preg_replace('/\n{3,}/', "\n\n", $texto);

        return trim($texto);
    }
}
