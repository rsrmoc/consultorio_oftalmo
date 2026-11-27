<div class="col-md-9 col-sm-9 col-xs-12 col-lg-6">

    <div class="panel panel-white ui-sortable-handle">
        <div class="panel-heading">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="panel-title"><span class="glyphicon glyphicon-file" aria-hidden="true"></span> Documentos para Impressão
                    </h3>
                    <div class="panel-control">
                        <span class="label label-primary" x-show="CHECKLIST_ADMISSAO.formulario?.cd_formulario">
                            <i class="fa fa-pencil"></i> Edição do formulário com ID:
                            <span x-text="CHECKLIST_ADMISSAO.formulario?.cd_formulario ?? '--'"></span>
                        </span>
                    </div>

                </div>
            </div>
        </div>
        <div class="panel-body" x-data="{ index: 0, showHistory: false }">

            <div class="clearfix">
                <a target="_blank" href="/rpclinica/imprimir-prontuario-eletronico-antimicrobiano/{{ $agendamento->cd_agendamento }}" style="line-height: 2px;"><span aria-hidden="true" class="icon-printer" ></span> Solicitação de Antimicrobianos</a> <Br>
                <a target="_blank" href="/rpclinica/imprimir-prontuario-eletronico-check_list_admissao/{{ $agendamento->cd_agendamento }}" style="line-height: 2px;"><span aria-hidden="true" class="icon-printer" ></span> Check List de Admissão</a> <Br>
                <a target="_blank" href="/rpclinica/imprimir-prontuario-eletronico-ficha_medicamentos_materiais/{{ $agendamento->cd_agendamento }}" style="line-height: 2px;"><span aria-hidden="true" class="icon-printer" ></span> Ficha de Medicamentos/Materiais</a> <Br>
                <a target="_blank" href="/rpclinica/imprimir-prontuario-eletronico-formulario_solicitacao_medicamentos_controlados/{{ $agendamento->cd_agendamento }}" style="line-height: 2px;"><span aria-hidden="true" class="icon-printer" ></span>Formulário de Solicitação de Medicamentos controlados - Bloco Cirúrgico</a> <Br>
                <a target="_blank" href="/rpclinica/imprimir-prontuario-eletronico-termo_cirugico/{{ $agendamento->cd_agendamento }}" style="line-height: 2px;"><span aria-hidden="true" class="icon-printer" ></span> Termo de Consentimento para procedimento cirúrgico</a><Br>
                <a target="_blank" href="/rpclinica/imprimir-prontuario-eletronico-termo_pterigio/{{ $agendamento->cd_agendamento }}" style="line-height: 2px;"><span aria-hidden="true" class="icon-printer" ></span> Termo de Consentimento Pterígio</a><Br>
                <a target="_blank" href="/rpclinica/imprimir-prontuario-eletronico-normas_acompanhantes/{{ $agendamento->cd_agendamento }}" style="line-height: 2px;"><span aria-hidden="true" class="icon-printer"></span> Normas para Acompanhantes</a><Br>
            </div>


        </div>
    </div>

</div>


