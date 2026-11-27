@php($bloco = $bloco ?? 'refracaoSugestiva')
@php($chave = $bloco.'.'.$grupo)
<div @click.outside="if (dpAberto === '{{ $chave }}') dpAberto = null">
    <input type="text" class="form-control input-sm text-center" autocomplete="off"
        x-model="{{ $bloco }}.{{ $grupo }}.dp"
        @input="salvarRefracao('{{ $bloco }}')"
        @focus="dpAberto = '{{ $chave }}'"
        @keydown.up.prevent="ajustarDP('{{ $chave }}', 0.5)"
        @keydown.down.prevent="ajustarDP('{{ $chave }}', -0.5)">
    <div class="prontuario-acuidade-dropdown prontuario-refracao-dropdown" x-show="dpAberto === '{{ $chave }}'" style="display: none;">
        <div class="prontuario-refracao-topo">
            <div class="prontuario-refracao-botoes">
                <button type="button" class="btn btn-default btn-xs" @click="ajustarDP('{{ $chave }}', 0.5)">+</button>
                <button type="button" class="btn btn-default btn-xs" @click="ajustarDP('{{ $chave }}', -0.5)">&minus;</button>
            </div>
            <span class="prontuario-refracao-dica">&uarr;&darr; ajusta 0,5</span>
        </div>
        <template x-for="(linha, idx) in dpLinhas" :key="idx">
            <div class="prontuario-acuidade-linha">
                <template x-for="valor in linha" :key="valor">
                    <span class="prontuario-acuidade-opcao"
                        :class="{ selecionado: {{ $bloco }}.{{ $grupo }}.dp === valor }"
                        @click="selecionarDP('{{ $chave }}', valor)"
                        x-text="valor"></span>
                </template>
            </div>
        </template>
    </div>
</div>
