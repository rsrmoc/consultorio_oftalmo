<div class="modal fade" id="escala-config">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="absolute-loading" style="display: none">
                <div class="line">
                    <div class="loading"></div>
                    <span style="font-weight: bold; font-size: 1.3em; font-style: italic" x-html="loadingAcao"></span>
                </div>
            </div>

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                <h4 class="modal-title" id="myLargeModalLabel" x-html="'Configuração de Escala ' ">Modal title</h4>
            </div>
            <div class="modal-body">

                <table class="table table-hover" width="100%">
                    <thead>
                        <tr class="active">
                            <th colspan="4" style="text-align: center">Dados da Escala</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="4" x-show="config.loadingconfig == false" style="text-align: center; background: white;">

                                <template x-if="config.whast=false">
                                    <code> <span class="glyphicon glyphicon-remove" aria-hidden="true"></span> <span x-html="config.descricao"></span> </code>
                                </template>
                                <template x-if="config.whast=true">
                                    <div>

                                        <template x-if="config?.conteudo?.dados?.conectado==true">
                                            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px;">
                                                
                                                <img :src="config.conteudo.dados.img" style="height: 100px; width: 100px; border-radius: 50%;  border: 3px solid #25D366; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" alt="Foto do Perfil">
                                                
                                                <h3 style="font-weight: 600; font-size: 20px; margin-top: 5px; margin-bottom: 5px; color: #333;" x-text="config.conteudo.dados.description"> </h3> 
                                                <h4 style="font-weight: 400; font-size: 16px; margin-bottom: 5px; color: #666;" x-text="config.conteudo.dados.name"> </h4>
                                                
                                               
                                                <a href="#" x-on:click="getDesconectarWhats()" class="btn btn-danger btn-addon btn-rounded btn-sm" style="padding: 5px 20px; font-size: 12px;">
                                                    <span class="glyphicon glyphicon-log-out" aria-hidden="true"></span> Desconectar do WhatsApp
                                                </a>
                                            </div>
                                        </template>

                                        <template x-if="config?.conteudo?.dados?.conectado==false">
                                            <div class="text-center">
                                                <img :src="config.conteudo.dados.image_qrcode" alt="QR Code WhatsApp" style="display: block; margin: 0 auto;" />
                                                <a href="#" x-on:click="getConfigEscala(3)" class="btn btn-success btn-addon btn-rounded btn-sm" style="padding: 5px 20px; font-size: 12px; margin-bottom: 10px;">
                                                    <span class="glyphicon glyphicon-log-out" aria-hidden="true"></span> Atualizar do WhatsApp
                                                </a>
                                                
                                            </div>
                                        </template>

                                    </div>
                                </template>
                            </td>
                            <td colspan="4" x-show="config.loadingconfig == true" style="text-align: center; padding: 10px;">
                                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 15px;">
                                    <div class="loading"></div>
                                    <span style="font-size: 1.1em; color: #555; font-weight: 500;">Processando Informação...</span>
                                </div>

                            </td>
                        </tr>
                    </tbody>
                    <thead>
                        <tr class="active">
                            <th colspan="4" style="text-align: center">Regua de Envio</th>
                        </tr>
                    </thead>
                </table>

                <form x-on:submit.prevent="storeConfigEscala" id="form-config-escalas">
                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Processo: <span class="red normal"> * </span></label>
                                <select class="form-control" tabindex="-1" style="width: 100%" name="processo" id="configProcesso" required>
                                    <option value="">Selecione</option>
                                    <option value="escala">Escala</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Nr.Dias: <span class="red normal">*</span></label>
                                <input type="text" class="form-control " name="dias" maxlength="10" aria-required="true" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tipo de Envio: <span class="red normal"> * </span></label>
                                <select class="form-control" tabindex="-1" style="width: 100%" name="tipo" id="configTipo" required>
                                    <option value="">Selecione</option>
                                    <option value="email">Email</option>
                                    <option value="whatsapp">WhatsApp</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2" style="text-align: center">
                            <button type="submit" class="btn btn-success" style="margin-top: 22px; width: 100%;"> <i class="fa fa-check"></i> Salvar </button>
                        </div>

                    </div>
                </form>

                <table class="table table-striped table-hover " style="margin-top: 40px;">
                    <thead>
                        <tr class="active">
                            <th class="text-left">Codigo</th>
                            <th class="text-left">Processo</th>
                            <th class="text-left">Nr.Dias</th>
                            <th class="text-left">Tipo Envio</th>
                            <th class="text-left">Usuario</th>
                            <th class="text-center">Excluir</th>
                        </tr>
                    </thead>

                    <tbody>
                        <template x-if="config.dados">
                            <template x-for="item in config.dados">
                                <tr>

                                    <th class="text-left"> <span x-text="item.cd_escala_config"></span> </th>
                                    <th class="text-left"> <span x-text="item.processo"></span> </th>
                                    <th class="text-left"> <span x-text="item.tp_envio"></span> </th>
                                    <th class="text-left"> <span x-text="item.nr_dias"></span> </th>
                                    <td class="text-left">
                                        <span x-text="item.usuario?.email"></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="glyphicon glyphicon-trash" style="color: brown; font-weight: 600; cursor: pointer;" x-on:click="deleteConfigEscala(item)" aria-hidden="true"></span>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>

            </div>

        </div>
    </div>

</div>
