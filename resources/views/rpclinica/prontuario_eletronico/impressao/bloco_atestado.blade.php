@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', $documento ? $documento['titulo_documento'] : 'Atestados e declarações')

@section('conteudo')
    {{--
        Um atestado ou declaração por documento ($documento de condutaImpressao()['atestados']['documentos']).
        Declarações levam as observações ("Mais informações" do bloco) no fim.
    --}}
    @if ($documento)
        <div style="margin-top: -6px;">
            @include('rpclinica.prontuario_eletronico.impressao.partials.atestado_documento')
            @if ($documento['observacoes'] && $observacoes)
                <div class="rotulo" style="margin: 20px 0 6px 0;">Observações</div>
                <div class="texto" style="font-size: 11.5px; line-height: 1.6;">{!! $observacoes !!}</div>
            @endif
        </div>
    @else
        <p class="vazio" style="margin-top: 20px;">Nenhum atestado ou declaração marcado neste atendimento.</p>
    @endif
@endsection
