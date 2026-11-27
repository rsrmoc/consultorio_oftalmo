@php
    $pacientePediatrico = $agendamento->paciente ?? null;
    $sexoPediatrico = ($pacientePediatrico && $pacientePediatrico->sexo === 'H') ? 'M' : 'F';
    $idadeMesesPediatrico = null;
    if ($pacientePediatrico && $pacientePediatrico->dt_nasc) {
        $idadeMesesPediatrico = \Carbon\Carbon::parse($pacientePediatrico->dt_nasc)->diffInMonths(now());
    }
@endphp
<style>
    .text-muted {
        font-size: 11px;
    }
</style>
<div class="col-md-12 col-sm-12 col-xs-12 col-lg-12" id="painelPediatrico"
    data-sexo="{{ $sexoPediatrico }}"
    data-idade-meses="{{ ($idadeMesesPediatrico !== null && $idadeMesesPediatrico <= 60) ? $idadeMesesPediatrico : '' }}">

    <div class="panel panel-white ui-sortable-handle">
        <div class="panel-heading" style="padding-left: 0px;">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="panel-title">
                        <i class="fa fa-fw fa-child"></i> Curvas de Crescimento
                    </h3>
                </div>
            </div>
        </div>

        <div class="panel-body">

            <div class="row" style="margin-bottom: 15px;">
                <div class="col-md-8">
                    <div class="btn-group" role="group" aria-label="Tipo de curva">
                        <button type="button" class="btn btn-default btn-sm metric-btn-pedi active"
                            data-metric="weight">Peso &times; Idade</button>
                        <button type="button" class="btn btn-default btn-sm metric-btn-pedi"
                            data-metric="height">Estatura &times; Idade</button>
                        <button type="button" class="btn btn-default btn-sm metric-btn-pedi"
                            data-metric="hc">Perímetro Cefálico</button>
                        <button type="button" class="btn btn-default btn-sm metric-btn-pedi"
                            data-metric="bmi">IMC &times; Idade</button>
                    </div>
                </div>
                <div class="col-md-4" style="text-align: right;">
                    <div class="btn-group" role="group" aria-label="Sexo">
                        <button type="button" class="btn btn-default btn-sm sex-btn-pedi" data-sex="M">Menino</button>
                        <button type="button" class="btn btn-default btn-sm sex-btn-pedi" data-sex="F">Menina</button>
                    </div>
                </div>
            </div>

            <div class="panel panel-default" style="margin-bottom: 15px;">
                <div class="panel-heading" style="padding: 10px 15px;">
                    <h4 class="panel-title" id="panelTitlePedi" style="font-size: 14px; display: inline-block;">Peso
                        por Idade</h4>
                    <span class="pull-right" style="font-size: 11px; color: #888;">
                        <span style="display:inline-block;width:10px;height:10px;background:#D7E6DE;margin-right:4px;"></span>P3–P97
                        <span style="display:inline-block;width:10px;height:10px;background:#B6D2C3;margin:0 4px 0 10px;"></span>P15–P85
                        <span style="display:inline-block;width:10px;height:10px;background:#1F4B4A;margin:0 4px 0 10px;"></span>Mediana
                        <span style="display:inline-block;width:10px;height:10px;background:#E8674E;margin:0 4px 0 10px;"></span>Paciente
                    </span>
                </div>
                <div class="panel-body" style="position: relative; height: 350px;">
                    <canvas id="growthChartPedi"></canvas>
                </div>
            </div>

            <div class="row" id="channelReadoutRowPedi" style="display: none; margin-bottom: 10px;">
                <div class="col-md-12">
                    <span class="label label-info" id="channelReadoutPedi" style="font-size: 12px;"></span>
                </div>
            </div>

            <div class="row" style="margin-bottom: 10px;">
                <div class="col-md-2">
                    <div class="form-group" style="margin-bottom: 5px;">
                        <label class="control-label">Idade (meses)</label>
                        <input type="number" class="form-control" id="ageInputPedi" min="0" max="60" step="0.5"
                            placeholder="ex: 14">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group" style="margin-bottom: 5px;">
                        <label class="control-label" id="valueLabelPedi">Peso (kg)</label>
                        <input type="number" class="form-control" id="valueInputPedi" min="0" step="0.01"
                            placeholder="ex: 10.2">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">&nbsp;</label>
                    <button type="button" class="btn btn-success" style="display: block; width: 100%;"
                        id="addBtnPedi">
                        <i class="fa fa-check-square-o"></i>&nbsp; Salvar Ponto
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Idade (m)</th>
                            <th id="colValueLabelPedi">Peso (kg)</th>
                            <th>Percentil Aprox.</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="pointsBodyPedi">
                        <tr>
                            <td colspan="4" class="text-muted" style="font-style: italic;">Nenhuma medida adicionada
                                ainda.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <small class="text-muted">
               <i class="fa fa-asterisk"></i> Valores de referência aproximados com base nos padrões de crescimento infantil da OMS, para fins
                educacionais e de rastreamento inicial. Não substituem as tabelas oficiais da OMS/Sociedade Brasileira
                de Pediatria nem avaliação clínica individualizada.
            </small>

        </div>
    </div>
</div>
