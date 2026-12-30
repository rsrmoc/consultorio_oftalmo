@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Consulta')

@section('conteudo')
    @php
        $temTexto = function ($html) {
            return trim(str_replace('&nbsp;', ' ', strip_tags((string) $html))) !== '';
        };
        $lateralidade = function ($v) {
            return $v == 'od' ? 'Olho direito' : ($v == 'oe' ? 'Olho esquerdo' : 'Ambos os olhos');
        };

        $temAnamnese = $temTexto($dados['historia_atual']) || $temTexto($dados['anamnese'])
            || $dados['antecedentes']->isNotEmpty() || $dados['cirurgias']->isNotEmpty() || $dados['habitos']->isNotEmpty()
            || $dados['outros_medicamentos']->isNotEmpty() || $dados['alergias']->isNotEmpty();

        // ----- Exames oftalmológicos -----
        $preenchido = function ($v) { return $v !== null && trim((string) $v) !== ''; };
        $olhos = ['od' => 'Direito', 'oe' => 'Esquerdo'];

        // Acuidade visual: só as colunas (sem/com correção) que têm valor
        $colunasAv = [];
        foreach (['avsc' => 'Sem correção', 'avcc' => 'Com correção'] as $chave => $rotulo) {
            $reg = $dados['olhos']->get($chave);
            if ($reg && ($preenchido($reg->od) || $preenchido($reg->oe))) $colunasAv[$chave] = $rotulo;
        }

        // Refrações na ordem do documento: objetivas (autorrefração) e subjetivas (refração)
        $camposObjetiva = ['esferico' => 'Esférico', 'cilindrico' => 'Cilíndrico', 'eixo' => 'Eixo', 'adicao' => 'Adição'];
        $camposSubjetiva = $camposObjetiva + ['av' => 'AV', 'dp' => 'DP'];
        $refracoesImpressao = [];
        foreach ([
            'autoref_estatica' => ['Refração objetiva estática', $camposObjetiva],
            'autoref_dinamica' => ['Refração objetiva dinâmica', $camposObjetiva],
            'refracao_estatica' => ['Refração subjetiva estática', $camposSubjetiva],
            'refracao_dinamica' => ['Refração subjetiva dinâmica', $camposSubjetiva],
        ] as $exame => [$titulo, $campos]) {
            $reg = $dados['refracoes']->get($exame);
            if (!$reg) continue;
            $temValor = false;
            foreach ($campos as $campo => $r) {
                if ($preenchido($reg->{$campo . '_od'}) || $preenchido($reg->{$campo . '_oe'})) { $temValor = true; break; }
            }
            if ($temValor) $refracoesImpressao[] = ['titulo' => $titulo, 'campos' => $campos, 'reg' => $reg];
        }

        $tonometrias = $dados['tonometria']->filter(function ($t) use ($preenchido) {
            return $preenchido($t->od) || $preenchido($t->oe);
        });
        $nomeAparelho = function ($v) use ($aparelhos) {
            return $aparelhos[$v] ?? ($v ? ucfirst(str_replace('_', ' ', $v)) : '—');
        };

        $linhasBiomicroscopia = $dados['biomicroscopia'] ? $dados['biomicroscopia']->linhasImpressao() : [];

        // Linhas "rótulo / O.D. / O.E." com algum valor
        $linhasPorOlho = function ($reg, array $campos) use ($preenchido) {
            $linhas = [];
            if (!$reg) return $linhas;
            foreach ($campos as $rotulo => [$colOd, $colOe]) {
                if ($preenchido($reg->{$colOd}) || $preenchido($reg->{$colOe})) $linhas[] = [$rotulo, $reg->{$colOd}, $reg->{$colOe}];
            }
            return $linhas;
        };

        $pressoes = $dados['pressao_intraocular']->filter(function ($p) use ($preenchido) {
            return $preenchido($p->od) || $preenchido($p->oe);
        });

        $curva = $dados['curva_tensional'];
        $horasCurva = $curva ? $curva->horas->filter(function ($h) use ($preenchido) {
            return $preenchido($h->od) || $preenchido($h->oe);
        }) : collect();
        $temCurva = $curva && ($horasCurva->isNotEmpty() || $preenchido($curva->ds_laudo));

        // Exames com um resultado por olho (tabela ProntuarioOlhos)
        $exameOlhos = function ($chave) use ($dados, $preenchido) {
            $reg = $dados['olhos']->get($chave);
            return ($reg && ($preenchido($reg->od) || $preenchido($reg->oe))) ? $reg : null;
        };
        $gonioscopia = $exameOlhos('gonioscopia');
        $esquiascopia = $exameOlhos('esquiascopia');
        $motilidade = $exameOlhos('motilidade-ocular');

        $linhasMapeamento = $dados['mapeamento_retina'] ? $dados['mapeamento_retina']->linhasImpressao() : [];

        $linhasReflexos = $linhasPorOlho($dados['reflexos'], [
            'Fotomotor direto' => ['fotomotor_direto_od', 'fotomotor_direto_oe'],
            'Consensual' => ['consensual_od', 'consensual_oe'],
            'DPAR' => ['dpar_od', 'dpar_oe'],
        ]);

        // Textos livres
        $textoExame = function ($chave) use ($dados, $preenchido) {
            $v = $dados['descricoes']->get($chave);
            return $preenchido($v) ? $v : null;
        };
        $coverTest = $textoExame('cover_test');
        $textosFinais = array_filter([
            'Informações adicionais' => $textoExame('inf_adicionais'),
            'Campo de confrontação' => $textoExame('campo_confrontacao'),
            'Teste de sensibilidade e mímica facial' => $textoExame('teste_sensibilidade'),
        ]);

        $temExames = !empty($colunasAv) || !empty($refracoesImpressao) || $tonometrias->isNotEmpty()
            || !empty($linhasBiomicroscopia) || $pressoes->isNotEmpty() || $temCurva || $gonioscopia || $esquiascopia
            || !empty($linhasMapeamento) || $motilidade || $coverTest || !empty($linhasReflexos) || !empty($textosFinais);

        // ----- Informações cirúrgicas -----
        // Texto do editor (summernote): sem caracteres invisíveis que a fonte do PDF não tem (viram "?")
        $htmlImpressao = function ($html) {
            return preg_replace('/[\x{200B}-\x{200D}\x{2060}\x{FEFF}]/u', '', (string) $html);
        };
        $anotacoesCirurgicas = $dados['anotacoes_cirurgicas']->filter(function ($a) use ($temTexto) { return $temTexto($a->conteudo); });
        $intercorrencias = $dados['intercorrencias']->filter(function ($i) use ($temTexto) { return $temTexto($i->conteudo); });
        $temCirurgia = $dados['dados_cirurgia']->isNotEmpty() || $dados['anestesias']->isNotEmpty()
            || $dados['produtos_utilizados']->isNotEmpty() || $dados['patologias_tratadas']->isNotEmpty()
            || $anotacoesCirurgicas->isNotEmpty() || $intercorrencias->isNotEmpty();
        $quantidade = function ($v) {
            return $v === null ? '—' : str_replace('.', ',', rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.'));
        };

        // Título "Exames oftalmológicos": sai dentro do primeiro bloco impresso, para não ficar sozinho no fim da página
        $tituloExamesPendente = true;
        $tituloExames = function () use (&$tituloExamesPendente) {
            if (!$tituloExamesPendente) return '';
            $tituloExamesPendente = false;
            return '<div class="secao" style="margin: 8px 0 14px 0;">Exames oftalmológicos</div>';
        };
        $tituloCirurgiaPendente = true;
        $tituloCirurgia = function () use (&$tituloCirurgiaPendente) {
            if (!$tituloCirurgiaPendente) return '';
            $tituloCirurgiaPendente = false;
            return '<div class="secao" style="margin: 8px 0 14px 0;">Informações cirúrgicas</div>';
        };
    @endphp

    {{-- ===================== ANAMNESE OFTALMOLÓGICA ===================== --}}
    @if ($temAnamnese)
        <div class="secao">Anamnese oftalmológica completa</div>

        @if ($temTexto($dados['historia_atual']))
            <div class="bloco">
                <h3>História da doença atual</h3>
                <div class="texto">{!! $dados['historia_atual'] !!}</div>
            </div>
        @endif

        @if ($temTexto($dados['anamnese']))
            <div class="bloco">
                <h3>Anamnese</h3>
                <div class="texto">{!! $dados['anamnese'] !!}</div>
            </div>
        @endif

        @if ($dados['antecedentes']->isNotEmpty())
            <div class="bloco inteiro">
                <h3>Antecedentes oftalmológicos</h3>
                <table class="grade">
                    <tr><th style="width: 70%;"></th><th>Situação</th></tr>
                    @foreach ($dados['antecedentes'] as $item)
                        <tr><td class="item">{{ $item->antecedente }}</td><td>{{ $item->situacao ?: '—' }}</td></tr>
                    @endforeach
                </table>
            </div>
        @endif

        @if ($dados['cirurgias']->isNotEmpty())
            <div class="bloco inteiro">
                <h3>Cirurgias oftalmológicas anteriores</h3>
                <table class="grade">
                    <tr><th style="width: 54%;"></th><th style="width: 25%;">Lateralidade</th><th>Data</th></tr>
                    @foreach ($dados['cirurgias'] as $item)
                        <tr>
                            <td class="item">{{ $item->cirurgia }}</td>
                            <td>{{ $lateralidade($item->lateralidade) }}</td>
                            <td>{{ $item->data ? \Carbon\Carbon::parse($item->data)->format('d/m/Y') : '—' }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @endif

        @if ($dados['habitos']->isNotEmpty())
            <div class="bloco inteiro">
                <h3>Hábitos de vida</h3>
                <div class="texto">{{ $dados['habitos']->pluck('habito')->filter()->implode(', ') }}</div>
            </div>
        @endif

        @if ($dados['outros_medicamentos']->isNotEmpty())
            <div class="bloco inteiro">
                <h3>Outros medicamentos em uso</h3>
                <table class="grade">
                    <tr><th style="width: 50%;"></th><th>Situação</th></tr>
                    @foreach ($dados['outros_medicamentos'] as $item)
                        <tr><td class="item">{{ $item->descricao }}</td><td>{{ $item->tipo === 'A' ? 'Cessado' : 'Em uso' }}</td></tr>
                    @endforeach
                </table>
            </div>
        @endif

        @if ($dados['alergias']->isNotEmpty())
            <div class="bloco inteiro">
                <h3>Alergias</h3>
                <table class="lista">
                    @foreach ($dados['alergias'] as $item)
                        <tr><td class="rotulo-lista">{{ $item->alergia }}</td><td class="valor">{{ $item->comentario ?: '—' }}</td></tr>
                    @endforeach
                </table>
            </div>
        @endif
    @endif

    {{-- ===================== EXAMES OFTALMOLÓGICOS ===================== --}}
    @if ($temExames)
        @if (!empty($colunasAv))
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>Acuidade visual</h3>
                <div class="rotulo" style="margin-bottom: 5px;">Para longe</div>
                <table class="grade">
                    <tr>
                        <th style="width: 20%;"></th>
                        @foreach ($colunasAv as $rotulo) <th class="centro">{{ $rotulo }}</th> @endforeach
                    </tr>
                    @foreach ($olhos as $olho => $rotuloOlho)
                        <tr>
                            <td class="item">{{ $rotuloOlho }}</td>
                            @foreach ($colunasAv as $chave => $rotulo)
                                <td class="num">{{ $dados['olhos']->get($chave)->{$olho} }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
            </div>
        @endif

        @foreach ($refracoesImpressao as $refracao)
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>{{ $refracao['titulo'] }}</h3>
                <table class="grade">
                    <tr>
                        <th style="width: 20%;"></th>
                        @foreach ($refracao['campos'] as $rotulo) <th class="centro">{{ $rotulo }}</th> @endforeach
                    </tr>
                    @foreach ($olhos as $olho => $rotuloOlho)
                        <tr>
                            <td class="item">{{ $rotuloOlho }}</td>
                            @foreach ($refracao['campos'] as $campo => $rotulo)
                                <td class="num">{{ $refracao['reg']->{$campo . '_' . $olho} }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
            </div>
        @endforeach

        @if ($tonometrias->isNotEmpty())
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>Tonometria</h3>
                @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_medicoes_aparelho', ['medicoes' => $tonometrias])
            </div>
        @endif

        @if (!empty($linhasBiomicroscopia))
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>Biomicroscopia</h3>
                @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_estruturas_olhos', ['linhas' => $linhasBiomicroscopia])
            </div>
        @endif

        @if ($pressoes->isNotEmpty())
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>Pressão intraocular</h3>
                @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_medicoes_aparelho', ['medicoes' => $pressoes])
            </div>
        @endif

        @if ($temCurva)
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>Curva tensional</h3>
                @include('rpclinica.prontuario_eletronico.impressao.partials.conteudo_curva_tensional', ['horas' => $horasCurva])
            </div>
        @endif

        @foreach (['Gonioscopia' => $gonioscopia, 'Esquiascopia' => $esquiascopia] as $titulo => $reg)
            @if ($reg)
                <div class="bloco inteiro">
                    {!! $tituloExames() !!}
                    <h3>{{ $titulo }}</h3>
                    @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_resultado_olhos', ['reg' => $reg])
                </div>
            @endif
        @endforeach

        @if (!empty($linhasMapeamento))
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>Mapeamento da retina/fundoscopia</h3>
                @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_estruturas_olhos', ['linhas' => $linhasMapeamento, 'larguraRotulo' => '39%', 'larguraOd' => '30.5%'])
            </div>
        @endif

        @if ($motilidade)
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>Motilidade ocular extrínseca</h3>
                @include('rpclinica.prontuario_eletronico.impressao.partials.tabela_resultado_olhos', ['reg' => $motilidade, 'larguraRotulo' => '64%'])
            </div>
        @endif

        @if ($coverTest)
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>Cover test</h3>
                <div class="texto">{!! nl2br(e($coverTest)) !!}</div>
            </div>
        @endif

        @if (!empty($linhasReflexos))
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>Reflexos</h3>
                <table class="grade">
                    <tr>
                        <th style="width: 20%;"></th>
                        <th class="centro">Olho direito</th>
                        <th class="centro">Olho esquerdo</th>
                    </tr>
                    @foreach ($linhasReflexos as [$rotulo, $od, $oe])
                        <tr>
                            <td class="item">{{ $rotulo }}</td>
                            <td class="num">{{ $od }}</td>
                            <td class="num">{{ $oe }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @endif

        @foreach ($textosFinais as $titulo => $texto)
            <div class="bloco inteiro">
                {!! $tituloExames() !!}
                <h3>{{ $titulo }}</h3>
                <div class="texto">{!! nl2br(e($texto)) !!}</div>
            </div>
        @endforeach
    @endif

    {{-- ===================== EXAMES COMPLEMENTARES ===================== --}}
    @foreach ($dados['exames_complementares'] as $i => $exame)
        <div class="bloco inteiro">
            {{-- Título da seção dentro do primeiro bloco para não ficar sozinho no fim da página --}}
            @if ($i === 0)
                <div class="secao" style="margin: 8px 0 14px 0;">Exames complementares</div>
            @endif
            <h3>{{ $exame['titulo'] }}</h3>
            @include('rpclinica.prontuario_eletronico.impressao.partials.exame_complementar', ['exame' => $exame])
        </div>
    @endforeach

    {{-- ===================== INFORMAÇÕES CIRÚRGICAS ===================== --}}
    @if ($dados['dados_cirurgia']->isNotEmpty())
        <div class="bloco inteiro">
            {!! $tituloCirurgia() !!}
            <h3>Dados da cirurgia</h3>
            <table class="grade">
                <tr><th style="width: 68%;"></th><th>Lateralidade</th></tr>
                @foreach ($dados['dados_cirurgia'] as $item)
                    <tr><td class="item">{{ $item->cirurgia }}</td><td>{{ $lateralidade($item->lateralidade) }}</td></tr>
                @endforeach
            </table>
        </div>
    @endif

    @if ($dados['anestesias']->isNotEmpty())
        <div class="bloco inteiro">
            {!! $tituloCirurgia() !!}
            <h3>Anestesias</h3>
            <table class="grade">
                <tr><th style="width: 72%;"></th><th>Anestesista</th></tr>
                @foreach ($dados['anestesias'] as $item)
                    <tr><td class="item">{{ $item->anestesia }}</td><td>{{ $item->anestesista ?: '—' }}</td></tr>
                @endforeach
            </table>
        </div>
    @endif

    @if ($dados['produtos_utilizados']->isNotEmpty())
        <div class="bloco inteiro">
            {!! $tituloCirurgia() !!}
            <h3>Produtos utilizados</h3>
            <table class="grade">
                <tr><th style="width: 69%;"></th><th>Quantidade</th></tr>
                @foreach ($dados['produtos_utilizados'] as $item)
                    <tr><td class="item">{{ $item->produto }}</td><td>{{ $quantidade($item->quantidade) }}</td></tr>
                @endforeach
            </table>
        </div>
    @endif

    @if ($dados['patologias_tratadas']->isNotEmpty())
        <div class="bloco inteiro">
            {!! $tituloCirurgia() !!}
            <h3>Patologia a ser tratada</h3>
            <table class="grade">
                <tr><th style="width: 34%;"></th><th style="width: 23%;">Lateralidade</th><th>Comentário</th></tr>
                @foreach ($dados['patologias_tratadas'] as $item)
                    <tr>
                        <td class="item">{{ $item->patologia }}</td>
                        <td>{{ $lateralidade($item->lateralidade) }}</td>
                        <td>{!! trim((string) $item->comentario) !== '' ? nl2br(e(trim($item->comentario))) : '—' !!}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endif

    {{-- Textos do editor podem passar de uma página: blocos sem "inteiro" --}}
    @if ($anotacoesCirurgicas->isNotEmpty())
        <div class="bloco">
            {!! $tituloCirurgia() !!}
            <h3>Anotação cirúrgica</h3>
            @foreach ($anotacoesCirurgicas as $item)
                <div class="texto" @if (!$loop->first) style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e5e7eb;" @endif>{!! $htmlImpressao($item->conteudo) !!}</div>
            @endforeach
        </div>
    @endif

    @if ($intercorrencias->isNotEmpty())
        <div class="bloco">
            {!! $tituloCirurgia() !!}
            <h3>Intercorrências</h3>
            @foreach ($intercorrencias as $item)
                <div class="texto" @if (!$loop->first) style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e5e7eb;" @endif>{!! $htmlImpressao($item->conteudo) !!}</div>
            @endforeach
        </div>
    @endif

    {{-- ===================== DIAGNÓSTICO ===================== --}}
    {{-- Título da seção dentro do primeiro bloco para não ficar sozinho no fim da página --}}
    @php
        $hipotesesDiagnosticas = $dados['hipoteses_diagnosticas']->filter(function ($h) use ($temTexto) { return $temTexto($h->conteudo); });
        $tituloDiagnosticoPendente = true;
        $tituloDiagnostico = function () use (&$tituloDiagnosticoPendente) {
            if (!$tituloDiagnosticoPendente) return '';
            $tituloDiagnosticoPendente = false;
            return '<div class="secao" style="margin: 0 0 14px 0;">Diagnóstico</div>';
        };
    @endphp

    @if ($hipotesesDiagnosticas->isNotEmpty())
        {{-- Texto do editor pode passar de uma página: bloco sem "inteiro" --}}
        <div class="bloco" style="margin-top: 22px;">
            {!! $tituloDiagnostico() !!}
            <h3>Hipóteses diagnósticas</h3>
            @foreach ($hipotesesDiagnosticas as $item)
                <div class="texto" @if (!$loop->first) style="margin-top: 10px;" @endif>{!! $htmlImpressao($item->conteudo) !!}</div>
            @endforeach
        </div>
    @endif

    @if ($dados['cids']->isNotEmpty())
        <div class="bloco inteiro" @if ($tituloDiagnosticoPendente) style="margin-top: 22px;" @endif>
            {!! $tituloDiagnostico() !!}
            <h3>CID</h3>
            <table class="lista">
                @foreach ($dados['cids'] as $item)
                    <tr>
                        <td class="rotulo-lista">{{ $item->cd_cid }} - {{ $item->ds_cid }}</td>
                        <td class="valor">{{ $item->predominante ? 'Predominante' : '' }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endif

    {{-- ===================== CONDUTA ===================== --}}
    @php $temConduta = collect($dados['conduta'])->filter()->isNotEmpty(); @endphp
    @if ($temConduta)
        @include('rpclinica.prontuario_eletronico.impressao.partials.conduta', ['conduta' => $dados['conduta']])
    @endif

    @if (!$temAnamnese && !$temExames && empty($dados['exames_complementares']) && !$temCirurgia
        && $hipotesesDiagnosticas->isEmpty() && $dados['cids']->isEmpty() && !$temConduta)
        <p class="vazio" style="margin-top: 20px;">Nenhuma informação registrada neste atendimento.</p>
    @endif

@endsection
