<style>
    .jstree-default .jstree-node {
        margin-left: 10px;
    }
    .jstree-default .jstree-anchor {
        font-size: 13px;
    }
</style>
<div class="row">
    <div class="col-md-3 col-sm-3 col-lg-3 col-xs-12  ">
        <div class="  panel-white ui-sortable-handle">
            <div class="panel-heading">
                <div class="row">
                    <div class="col-md-12">
                        <h3 class="panel-title">Menu</h3>
                    </div>
                </div>
            </div>
        </div>

        <div id="basicTree">
            <ul>

                <li data-jstree='{"opened":true}'>Prontuário
                    <ul>
                        <li data-jstree='{"type":"file"}' x-on:click="forms('ANAMNESE')"> Anamnese </li>
                        <li data-jstree='{"type":"file"}' x-on:click="forms('PRESCRICAO')"> Prescrição médica</li>
                        <li data-jstree='{"type":"file"}' x-on:click="forms('DOCUMENTO')"> Documentos </li>
                    </ul>
                </li>
                <li data-jstree='{"opened":true}'>Formulários
                    <ul>
                        <li data-jstree='{"type":"file"}' x-on:click="forms('EVOLUCAO')">Evolução Médica </li>
                        <li data-jstree='{"type":"file"}' x-on:click="forms('EVOLUCAO_ENF')">Evolução de Enfermagem </li>
                        <li data-jstree='{"type":"file"}' x-on:click="forms('FICHA_CIRURGICA')">Ficha Cirurgica e Anestesiológica
                        </li>
                        <li data-jstree='{"type":"file"}' x-on:click="forms('MED_CONTROLADO')">Formulário de Medicamentos
                            Controlados</li>
                        <li data-jstree='{"type":"file"}' x-on:click="forms('LAUDO_SUS')">Laudos SUS</li>
                        <li data-jstree='{"type":"file"}' x-on:click="forms('IMPRESSOS')">Impressos</li>

                    </ul>
                </li>


            </ul>
        </div>
    </div>
    <div class="col-md-9 col-sm-9 col-lg-9 col-xs-12  ">

    </div>

    <div x-show="telaAtiva==null">
        <div class="col-md-9 col-sm-9 col-lg-7 col-xs-12  " style="text-align: center;">
            <img class="img-fluid" style="  margin-top: 20px;" src="{{ asset('assets\images\oftalmo.png') }}">
        </div>
    </div>

    <div x-show="telaAtiva=='ANAMNESE'">
        @include('rpclinica.consultorio.formularios.oftalmologia.anamnese.formulario', [
            'agendamento' => $agendamento,
        ])
    </div>

    <div x-show="telaAtiva=='PRESCRICAO'">
        @include('rpclinica.consultorio.formularios.oftalmologia.prescricao_eletronica.formulario', [
            'agendamento' => $agendamento,
        ])
    </div>

    <div x-show="telaAtiva=='EVOLUCAO'">
        @include('rpclinica.consultorio.formularios.oftalmologia.evolucao.formulario', [
            'agendamento' => $agendamento,
        ])
    </div>

    <div x-show="telaAtiva=='EVOLUCAO_ENF'">
        @include('rpclinica.consultorio.formularios.oftalmologia.evolucao_enf.formulario', [
            'agendamento' => $agendamento,
        ])
    </div>

    <div x-show="telaAtiva=='ANTIMICROBIANO'">
        @include('rpclinica.consultorio.formularios.oftalmologia.antimicrobiano.formulario', [
            'agendamento' => $agendamento,
        ])
    </div>

    <div x-show="telaAtiva=='CHECKLIST_ADMISSAO'">
        @include('rpclinica.consultorio.formularios.oftalmologia.checklist_admissao.formulario', [
            'agendamento' => $agendamento,
        ])
    </div>
    <div x-show="telaAtiva=='DOCUMENTO'">
        @include('rpclinica.consultorio.formularios.oftalmologia.documentos.formulario', [
            'agendamento' => $agendamento,
        ])
    </div>

     <div x-show="telaAtiva=='FICHA_CIRURGICA'">
        @include('rpclinica.consultorio.formularios.oftalmologia.ficha_cirurg.formulario', [
            'agendamento' => $agendamento,
        ])
    </div>
     <div x-show="telaAtiva=='LAUDO_SUS'">
        @include('rpclinica.consultorio.formularios.oftalmologia.laudo_sus.formulario', [
            'agendamento' => $agendamento,
        ])
    </div>
     <div x-show="telaAtiva=='IMPRESSOS'">
        @include('rpclinica.consultorio.formularios.oftalmologia.impressos.formulario', [
            'agendamento' => $agendamento,
        ])
    </div>


    <div class="modal fade modalHistFormularios" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                    <h4 class="modal-title" id="myLargeModalLabel"
                        style="font-size: 30px;font-weight: 300;font-style: italic;">
                        {{ $agendamento->paciente->nm_paciente }}</h4>
                </div>
                <div class="modal-body" x-html="modalConteudo">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
</div>
