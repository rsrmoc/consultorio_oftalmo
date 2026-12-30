{{--
    Bloco com lista numerada. O título da seção (se pendente), o h3, o cabeçalho e o primeiro item
    ficam juntos na mesma página; os demais itens quebram entre páginas um a um.
    Parâmetros: $titulo, $cabecalho, $itens, $tituloSecao (closure), $depois (HTML opcional ao final)
--}}
<div class="bloco">
    <div style="page-break-inside: avoid;">
        {!! $tituloSecao() !!}
        <h3>{{ $titulo }}</h3>
        @if (!empty($itens))
            <div class="rotulo cabeca-lista">{{ $cabecalho }}</div>
            @include('rpclinica.prontuario_eletronico.impressao.partials.item_numerado', ['item' => $itens[0], 'numero' => 1])
        @elseif (!empty($depois))
            {!! $depois !!}
        @endif
    </div>
    @foreach (array_slice($itens, 1) as $i => $item)
        @include('rpclinica.prontuario_eletronico.impressao.partials.item_numerado', ['item' => $item, 'numero' => $i + 2])
    @endforeach
    @if (!empty($itens) && !empty($depois))
        <div style="page-break-inside: avoid;">{!! $depois !!}</div>
    @endif
</div>
