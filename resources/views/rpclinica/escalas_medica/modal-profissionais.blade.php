<div class="modal fade" id="cad-profissionais">
 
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
                    <h4 class="modal-title" id="myLargeModalLabel" x-html="'Cadastro de Profissionais' ">Modal title</h4>
                </div>
                <div class="modal-body">
  
                    <div role="tabpanel">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs" role="tablist">
                            <li role="presentation" class="active"><a href="#tabProfCadastro" role="tab" data-toggle="tab" aria-expanded="true">Cadastro</a></li>
                            <li role="presentation" class=""><a href="#tabProfDisponibilidade" role="tab" data-toggle="tab" aria-expanded="false">Disponibilidade</a></li> 
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane fade active in" id="tabProfCadastro">
                                
                                <form x-on:submit.prevent="storeProfissionais" id="form-profissionais">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Profissional: <span class="red normal"></span></label>
                                                <select class="form-control"   style="width: 100%" id="idProfissional"  name="profissional"  >
                                                    <option value="">Selecione Profissional</option>
                                                        @foreach($parametros['getProfissionais'] as $key => $prof)
                                                            <option value="{{ $prof->cd_profissional }}"> {{ $prof->nm_profissional }}</option>
                                                        @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3"  >
                                            <div class="form-group">
                                                <label>Data Nascimento: <span class="red normal"></span></label>
                                                <input type="date" class="form-control required" 
                                                    name="dt_nasc" maxlength="100" aria-required="true" x-model="cad_prof.dt_nasc" >
                                            </div>
                                        </div> 
                                        <div class="col-md-3"  >
                                            <div class="form-group">
                                                <label>Sexo: <span class="red normal">*</span></label>
                                                <select name="sexo" id="idSexo"  class="js-states form-control select2-hidden-accessible"  
                                                    style="display: none; width: 100%" aria-hidden="true" required  >
                                                        <option value="">Selecione</option>
                                                        <option value="M"  >Masculino</option>
                                                        <option value="F" >Feminino</option> 
                                                </select>
                                            </div>
                                        </div> 
                                        <div class="col-md-4 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label>WhatsApp </label>

                                                <div class="input-group m-b-sm">
                                                    <input class="form-control" x-mask="(99) 99999-9999" name="whatsapp" x-model="cad_prof.whast" >
                                                    <span class="input-group-addon" style=" padding: 2px 10px;" x-on:click="validarZap">
                                                        <template x-if="loadWast==false">
                                                        <i aria-hidden="true" id="Zap"
                                                            style="margin-right: 0px; font-size: 24px; padding: 4px px 8px; cursor: pointer;"   
                                                            x-bind:class="'fa fa-whatsapp'"></i>
                                                        </template>
                                                        <template x-if="loadWast==true">
                                                            <i class="fa fa-refresh fa-spin " style="margin-right: 0px; font-size: 24px; padding: 4px px 8px;"></i>
                                                        </template>
                                                    </span>
                                                </div>
              
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label>Email </label>
                                                <input type="email" class="form-control"   value=""  x-model="cad_prof.email"
                                                    name="email" maxlength="100" aria-required="true" placeholder="Email">
                                            </div>
                                        </div>
                                        <div class="col-md-2"  >
                                            <div class="form-group">
                                                <label>Escala Medica: <span class="red normal">*</span></label>
                                                <select name="sn_escala" id="snEscala"     
                                                    style="display: none; width: 100%" aria-hidden="true" required  >
                                                        <option value="">Selecione</option>
                                                        <option value="S"  >Sim</option>
                                                        <option value="N" >Não</option> 
                                                </select>
                                            </div>
                                        </div> 
                                
                                        <div class="col-md-12" style="text-align: center"> 
                                            <button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> Salvar </button>
                                        </div>
                                    </div>
                                </form>
                                   
                            </div>

                            <div role="tabpanel" class="tab-pane fade" id="tabProfDisponibilidade">
                               
                                <form x-on:submit.prevent="dispProfissional('I')" id="form-profissionais-disp">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label><i class="fa fa-search"></i> Profissional: <span class="red normal">*</span></label>
                                                <select class="form-control"   style="width: 100%" id="dispProfissional"  name="profissional"  >
                                                    <option value="">Selecione Profissional</option>
                                                        @foreach($parametros['getProfissionais'] as $key => $prof)
                                                            <option value="{{ $prof->cd_profissional }}"> {{ $prof->nm_profissional }}</option>
                                                        @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3"  >
                                            <div class="form-group">
                                                <label><i class="fa fa-search"></i> Data Inicial: <span class="red normal">*</span></label>
                                                <input type="date" class="form-control required"  x-on:change="dispProfissional('C')" 
                                                    name="dti" maxlength="10" aria-required="true" x-model="disp.dti"   >
                                            </div>
                                        </div> 
                                       
                                        <div class="col-md-3"  >
                                            <div class="form-group">
                                                <label><i class="fa fa-search"></i> Data Final: <span class="red normal">*</span></label>
                                                <input type="date" class="form-control required"  x-on:change="dispProfissional('C')" 
                                                    name="dtf" maxlength="10" aria-required="true" x-model="disp.dtf"   >
                                            </div>
                                        </div> 
                                
                                        <div class="col-md-1" style="text-align: center"> 
                                          
                                            <button type="submit" style="margin-top: 22px;" class="btn btn-success"> 
                                                <template x-if="loadingDispProf">
                                                    <i class="fa fa-refresh fa-spin "></i> 
                                                </template>
                                                <template x-if="!loadingDispProf">
                                                    <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                                                </template>
                                                
                                            </button>
                                        </div>
                                    </div>
                                </form>


                                <table  class="table table-striped table-hover " style="margin-top: 40px;"> 
                                    <thead>
                                        <tr class="active">  
                                            <th class="text-left">Codigo</th>
                                            <th class="text-left">Profissional</th>
                                            <th class="text-left">Data</th>
                                            <th class="text-left">Dia</th>
                                            <th class="text-left">Usuario</th> 
                                            <th class="text-center">Excluir</th> 
                                        </tr>
                                    </thead> 
                            
                                    <tbody>
                                        <template x-if="dispQuery">
                                            <template x-for="item in dispQuery">
                                                <tr> 
                                                  
                                                    <th class="text-left"> <span x-text="item.cd_disponibilidade"></span> </th>
                                                    <th class="text-left"> <span x-text="item.profissional?.nm_profissional"></span>  </th>
                                                    <th class="text-left"> <span x-text="item.data"></span> </th>
                                                    <td class="text-left"> <span x-text="item.dia_semana"></span> </td> 
                                                    <td class="text-left">
                                                        <span x-text="item.usuario?.email"></span>  
                                                    </td>  
                                                    <td class="text-center">  
                                                        <span class="glyphicon glyphicon-trash" style="color: brown; font-weight: 600; cursor: pointer;" x-on:click="deletedispProfissional(item)" aria-hidden="true"></span> 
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
               
            </div>
        </div>
 
</div>
