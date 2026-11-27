@php($bloco = $bloco ?? 'refracao')
@php($chave = $bloco.'.'.$grupo)
<div @click.outside="if (eixoAberto === '{{ $chave }}') eixoAberto = null">
    <input type="text" class="form-control input-sm text-center" autocomplete="off"
        x-model="{{ $bloco }}.{{ $grupo }}.eixo"
        @input="salvarRefracao('{{ $bloco }}')"
        @focus="eixoAberto = '{{ $chave }}'"
        @keydown.up.prevent="ajustarEixo('{{ $chave }}', 5)"
        @keydown.down.prevent="ajustarEixo('{{ $chave }}', -5)">
    <div class="prontuario-acuidade-dropdown prontuario-refracao-dropdown prontuario-eixo-dropdown" x-show="eixoAberto === '{{ $chave }}'" style="display: none;">
        <div class="prontuario-refracao-topo">
            <div class="prontuario-refracao-botoes">
                <button type="button" class="btn btn-default btn-xs" @click="ajustarEixo('{{ $chave }}', 5)">+</button>
                <button type="button" class="btn btn-default btn-xs" @click="ajustarEixo('{{ $chave }}', -5)">&minus;</button>
            </div>
            <span class="prontuario-refracao-dica">&uarr;&darr; ajusta 5&deg;</span>
        </div>
        <template x-for="(linha, idx) in eixoLinhas" :key="idx">
            <div class="prontuario-acuidade-linha">
                <template x-for="valor in linha" :key="valor">
                    <span class="prontuario-acuidade-opcao"
                        :class="{ selecionado: {{ $bloco }}.{{ $grupo }}.eixo === valor }"
                        @click="selecionarEixo('{{ $chave }}', valor)"
                        x-text="valor"></span>
                </template>
            </div>
        </template>
    </div>
</div>
