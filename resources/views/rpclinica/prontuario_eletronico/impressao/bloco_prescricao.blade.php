@extends('rpclinica.prontuario_eletronico.impressao.layout')

@section('titulo', $titulo)

@section('conteudo')
    {{--
        Prescrição (receita comum ou antimicrobianos). $itens vem de ProntuarioEletronico::prescricoesImpressao().
        Medicamentos agrupados pela via de uso ("Uso sublingual"), numerados em sequência no documento.
    --}}
    @php
        $grupos = collect($itens)->groupBy(function ($item) { return $item['via'] ?? ''; });
        $numero = 0;
    @endphp

    @forelse ($grupos as $via => $medicamentos)
        <div style="margin-top: {{ $loop->first ? 4 : 16 }}px;">
            <div class="rotulo cabeca-lista">{{ $via !== '' ? $via : 'Via de uso não informada' }}</div>
            @foreach ($medicamentos as $item)
                @php $numero++; @endphp
                <table class="item-num">
                    <tr>
                        <td class="n"><div class="circulo" style="margin-top: 2px;">{{ $numero }}</div></td>
                        <td>
                            <div class="presc-nome">{{ $item['nome'] }}</div>
                            @if ($item['produto'])
                                <div class="presc-produto">{{ $item['produto'] }}</div>
                            @endif
                            @if ($item['posologia'])
                                <div class="presc-posologia">{{ $item['posologia'] }}</div>
                            @endif
                            @if ($item['orientacao'])
                                <div class="presc-orientacao">{!! $item['orientacao'] !!}</div>
                            @endif
                        </td>
                        @if ($item['quantidade'])
                            <td class="etiqueta"><span class="pilula">{{ $item['quantidade'] }}</span></td>
                        @endif
                    </tr>
                </table>
            @endforeach
        </div>
    @empty
        <p class="vazio" style="margin-top: 20px;">Nenhum medicamento prescrito neste atendimento.</p>
    @endforelse
@endsection
