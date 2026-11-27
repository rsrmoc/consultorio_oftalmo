@php($bloco = $bloco ?? 'refracao')
@php($alinhar = $alinhar ?? 'esquerda')
@php($chave = $bloco.'.'.$grupo.'.'.$campo)
<div @click.outside="if (refracaoAberto === '{{ $chave }}') refracaoAberto = null">
    <input type="text" class="form-control input-sm text-center" autocomplete="off"
        x-model="{{ $bloco }}.{{ $grupo }}.{{ $campo }}"
        @input="salvarRefracao('{{ $bloco }}')"
        @focus="refracaoAberto = '{{ $chave }}'"
        @keydown.up.prevent="ajustarRefracao('{{ $chave }}', 0.25)"
        @keydown.down.prevent="ajustarRefracao('{{ $chave }}', -0.25)">
    <div class="prontuario-acuidade-dropdown prontuario-refracao-dropdown {{ $alinhar === 'direita' ? 'prontuario-dropdown-direita' : '' }}" x-show="refracaoAberto === '{{ $chave }}'" style="display: none;">
        <div class="prontuario-refracao-topo">
            <div class="prontuario-refracao-botoes">
                <button type="button" class="btn btn-default btn-xs" :class="{ active: (refracaoSinal['{{ $chave }}'] || '-') === '+' }" @click="definirSinalRefracao('{{ $chave }}', '+')">+</button>
                <button type="button" class="btn btn-default btn-xs" :class="{ active: (refracaoSinal['{{ $chave }}'] || '-') === '-' }" @click="definirSinalRefracao('{{ $chave }}', '-')">&minus;</button>
                <button type="button" class="btn btn-default btn-xs" @click="inverterSinalRefracao('{{ $chave }}')">+/-</button>
            </div>
            <span class="prontuario-refracao-dica">&uarr;&darr; ajusta 0,25</span>
        </div>
        <template x-for="(linha, idx) in refracaoLinhas" :key="idx">
            <div class="prontuario-acuidade-linha">
                <template x-for="valor in linha" :key="valor">
                    <span class="prontuario-acuidade-opcao"
                        :class="{ selecionado: {{ $bloco }}.{{ $grupo }}.{{ $campo }} === (refracaoSinal['{{ $chave }}'] || '-') + valor }"
                        @click="selecionarRefracao('{{ $chave }}', valor)"
                        x-text="((refracaoSinal['{{ $chave }}'] || '-') === '+' ? '+' : '-') + valor"></span>
                </template>
            </div>
        </template>
    </div>
</div>
