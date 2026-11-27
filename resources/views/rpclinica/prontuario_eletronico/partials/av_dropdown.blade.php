@php($bloco = $bloco ?? 'refracaoSugestiva')
@php($chave = $bloco.'.'.$grupo)
@php($alinhar = $alinhar ?? 'esquerda')
<div @click.outside="if (avAberto === '{{ $chave }}') avAberto = null">
    <input type="text" class="form-control input-sm text-center" autocomplete="off"
        x-model="{{ $bloco }}.{{ $grupo }}.av"
        @input="salvarRefracao('{{ $bloco }}')"
        @focus="avAberto = '{{ $chave }}'">
    <div class="prontuario-acuidade-dropdown prontuario-refracao-dropdown prontuario-av-dropdown {{ $alinhar === 'direita' ? 'prontuario-dropdown-direita' : '' }}" x-show="avAberto === '{{ $chave }}'" style="display: none;">
        <template x-for="(linha, idx) in acuidadeLinhas" :key="idx">
            <div class="prontuario-acuidade-linha">
                <template x-for="opcao in linha" :key="opcao">
                    <span class="prontuario-acuidade-opcao"
                        :class="{ selecionado: {{ $bloco }}.{{ $grupo }}.av === opcao }"
                        @click="selecionarAV('{{ $chave }}', opcao)"
                        x-text="opcao"></span>
                </template>
            </div>
        </template>
    </div>
</div>
