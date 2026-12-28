{{-- Topo dos formulários do SUS: logo da clínica à esquerda, marca do SUS à direita, título centralizado.
     Parâmetros: $tituloSus, $subtituloSus (opcional) --}}
<table class="sus-topo">
    <tr>
        <td class="logo">
            @if ($empresa && $empresa->logo)
                <img src="data:{{ $empresa->type_logo ?: 'image/png' }};base64,{{ $empresa->logo }}">
            @else
                <b style="font-size: 13px;">{{ $empresa->nm_empresa ?? '' }}</b>
            @endif
        </td>
        <td style="text-align: right;">
            <table style="border-collapse: collapse; margin-left: auto;">
                <tr>
                    <td style="vertical-align: middle; padding: 0 3px 0 0;"><span class="sus-marca">SUS</span></td>
                    <td style="vertical-align: middle; padding: 0;"><img src="{{ $marcaSus }}" style="width: 36px; height: 36px;"></td>
                </tr>
            </table>
        </td>
    </tr>
</table>
<div class="sus-titulo">{{ $tituloSus }}</div>
@if (!empty($subtituloSus))
    <div class="sus-subtitulo">{{ $subtituloSus }}</div>
@endif
