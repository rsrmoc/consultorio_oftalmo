<div class="modal fade" id="repasse-config">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="absolute-loading" style="display: none">
                <div class="line">
                    <div class="loading"></div>
                    <span style="font-weight: bold; font-size: 1.3em; font-style: italic" x-html="typeof loadingAcao !== 'undefined' ? loadingAcao : ''"></span>
                </div>
            </div>

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"> 
                    <span aria-hidden="true" style="padding-top: 20px;"><span aria-hidden="true" class="icon-close"></span></span>                
                </button>
                <h4 class="modal-title" id="myLargeModalLabel" x-html="'Configuração de Repasse ' "> </h4>
            </div>
            <div class="modal-body">

                <table class="table table-hover" width="100%">
             
                    <thead>
                        <tr class="active">
                            <th colspan="4" style="text-align: center">Configuração Repasse</th>
                        </tr>
                    </thead>
                </table>
                <form x-on:submit.prevent="storeConfigRepasse" id="form-config-repasse">
                    <div class="row"> 
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Nfes (%): <span class="red normal">*</span></label>
                                <input type="text" class="form-control" name="perc_nf" x-model="perc_nf" @blur="formatPercNf()" maxlength="10" aria-required="true" required placeholder="0,00">
                            </div>
                        </div> 
                        <div class="col-md-2" style="text-align: center">
                            <button type="submit" class="btn btn-success" style="margin-top: 22px; width: 100%;"> <i class="fa fa-check"></i> Salvar </button>
                        </div>

                    </div>
                </form>
                  

            </div>

        </div>
    </div>

</div>
