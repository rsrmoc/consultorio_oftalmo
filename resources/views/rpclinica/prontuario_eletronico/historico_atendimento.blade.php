{{-- Histórico (coluna da direita): todos os blocos preenchidos de um atendimento --}}
<div class="historico-atendimento-conteudo">
    @if (empty($secoes))
        <p class="text-muted" style="font-style: italic; margin: 0;">Nenhum bloco preenchido neste atendimento.</p>
    @else
        @php $grupoAtual = null; @endphp
        @foreach ($secoes as $secao)
            @if ($secao['grupo'] !== $grupoAtual)
                @php $grupoAtual = $secao['grupo']; @endphp
                <h4 class="historico-atendimento-grupo">{{ $grupoAtual }}</h4>
            @endif
            <div class="historico-atendimento-bloco">
                <div class="historico-atendimento-titulo">
                    {{ $secao['titulo'] }}
                    @if (!empty($secao['imprimir']))
                        {{-- Mesmo PDF do impressaoDocumentos('{{ tipo }}'), mas deste atendimento --}}
                        <a class="historico-atendimento-imprimir" target="_blank" title="Imprimir"
                            href="{{ url('/rpclinica/json/prontuario-eletronico-impressao/' . $secao['imprimir'] . '/' . $agendamento->cd_agendamento) }}">
                            <span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                        </a>
                    @endif
                </div>
                <div class="historico-atendimento-corpo">
                    {!! $secao['conteudo'] !!}
                </div>
            </div>
        @endforeach
    @endif
</div>
