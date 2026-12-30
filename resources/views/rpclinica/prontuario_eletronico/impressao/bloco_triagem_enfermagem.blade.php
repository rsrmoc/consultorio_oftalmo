{{-- Documento do bloco "Triagem Enfermagem": informações registradas no pré-exame (agendamento.informacoes_adicionais)
     e os anexos enviados (prontuario_triagem). Espera $informacoes (texto) e $anexos (coleção com nm_exame, nm_usuario, obs, arquivo, created_at). --}}
@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', 'Triagem de Enfermagem')

@section('conteudo')
    @php
        $informacoes = trim((string) ($informacoes ?? ''));
        $anexos = $anexos ?? collect();
    @endphp

    @if ($informacoes === '' && $anexos->isEmpty())
        <p class="vazio" style="margin-top: 20px;">Nenhuma informação registrada na triagem deste atendimento.</p>
    @else
        @if ($informacoes !== '')
            <div class="caixa-cinza" style="margin-top: 4px;">
                <div class="rotulo">Informações do atendimento</div>
                <div class="texto" style="margin-top: 3px;">{!! nl2br(e($informacoes)) !!}</div>
            </div>
        @endif

        @if ($anexos->isNotEmpty())
            <div style="margin-top: {{ $informacoes !== '' ? '16px' : '4px' }};">
                <div class="rotulo cabeca-lista">
                    {{ $anexos->count() }} {{ $anexos->count() == 1 ? 'anexo enviado' : 'anexos enviados' }}
                </div>
                @foreach ($anexos as $i => $anexo)
                    @php
                        $extensao = strtolower(pathinfo((string) $anexo->arquivo, PATHINFO_EXTENSION));
                        $ehImagem = in_array($extensao, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg']);
                        $descricao = trim((string) $anexo->obs);
                    @endphp
                    <table class="item-num">
                        <tr>
                            <td class="n"><div class="circulo">{{ $i + 1 }}</div></td>
                            <td>
                                <div class="item-nome">{{ $anexo->nm_exame ?? 'Anexo' }}</div>
                                <div class="item-detalhe">
                                    Enviado por {{ $anexo->nm_usuario ?? $anexo->cd_usuario }}
                                    @if ($anexo->created_at) em {{ $anexo->created_at->format('d/m/Y H:i') }} @endif
                                </div>
                                @if ($descricao !== '')
                                    <div class="texto item-texto">{!! nl2br(e($descricao)) !!}</div>
                                @endif
                            </td>
                            <td class="etiqueta">
                                <span class="pilula">{{ $ehImagem ? 'Imagem' : 'Documento' }}{{ $extensao ? ' · ' . strtoupper($extensao) : '' }}</span>
                            </td>
                        </tr>
                    </table>
                @endforeach
            </div>
        @endif
    @endif
@endsection
