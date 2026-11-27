@php($bloco = $bloco ?? 'biomicroscopia')
@php($salvar = $salvar ?? ('salvar' . ucfirst($bloco) . '()'))
<div class="form-group">
    @if ($label !== '')
        <label class="control-label" style="font-weight: 600;">{{ $label }}</label>
    @endif
    <div class="row">
        <div class="col-sm-5">
            <div class="input-group">
                <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> D</span>
                <input type="text" class="form-control" autocomplete="off" placeholder="Resultado"
                    x-model="{{ $bloco }}.campos.{{ $chave }}.od"
                    @input="{{ $salvar }}">
            </div>
        </div>
        <div class="col-sm-5">
            <div class="input-group">
                <span class="input-group-addon"><span class="icon-eye" aria-hidden="true"></span> E</span>
                <input type="text" class="form-control" autocomplete="off" placeholder="Resultado"
                    x-model="{{ $bloco }}.campos.{{ $chave }}.oe"
                    @input="{{ $salvar }}">
            </div>
        </div>
        <div class="col-sm-2" style="padding-top: 7px;">
            <i class="fa fa-copy" data-toggle="tooltip" title="Copiar valores O.D. para O.E."
                style="cursor: pointer; font-size: 18px;"
                @click="{{ $bloco }}.campos.{{ $chave }}.oe = {{ $bloco }}.campos.{{ $chave }}.od; {{ $salvar }}"></i>
        </div>
    </div>
</div>
