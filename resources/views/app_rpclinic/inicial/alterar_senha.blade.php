@extends('app_rpclinic.layout.layout')

@section('button_left')
    <div class="d-flex flex-column align-items-center pt-0 m-0">
        <div class="brand-logo">
            <a href="javascript:;" class="d-flex justify-content-center align-items-center">
                <img src="{{ asset('assets/images/logo_menu.svg') }}" 
                     alt="Logo" 
                     style="height: 45px; width: auto;">
            </a>
        </div>
        <h6 class="mb-0 text-slate-700 font-bold uppercase tracking-tight" style="font-size: 11px; margin-top: -5px;">Alteração de Senha</h6>
    </div>
@endsection




@section('content')


       <!--start to page content-->
       <div class="page-content p-0" x-data="appSenha" style="margin-top: -30px !important;">
        <div class="border-0 bg-transparent">
          <div >
             <form x-on:submit.prevent="saveProfile" class="row g-3 needs-validation px-2"
              id="formProfile">
               @csrf
                <div class="col-12">
                    <div class="form-floating">
                      <input type="text" class="form-control rounded-3 border-0 shadow-sm" id="nm_header_doc" placeholder="Nome do Usuario"
                        value="{{ auth()->guard('rpclinica')->user()->nm_header_doc }}" name="nm_header_doc">
                      <label for="nm_header_doc">Nome do Usuario</label>
                    </div>
                </div>
       
               <div class="col-12">
                   <div class="form-floating">
                     <input type="password" class="form-control rounded-3 border-0 shadow-sm" id="conselho_header_doc" 
                     placeholder="Senha Atual" name="senha_atual" x-model="senhaAtual">
                     <label for="conselho_header_doc">Informe a senha Atual</label>
                   </div>
               </div>
               <div class="col-12">
                 <div class="form-floating">
                   <input type="password" class="form-control rounded-3 border-0 shadow-sm" id="email" placeholder="Nova Senha"
                      name="senha" x-model="senhaNova">
                   <label for="email">Informe uma nova Senha</label>
                 </div>
               </div>
               <div class="col-12">
                 <div class="form-floating">
                   <input type="password" class="form-control rounded-3 border-0 shadow-sm" id="celular" placeholder="Confirme a nova Senha"
                    name="senha_confirmacao" x-model="senhaConfirmacao">
                   <label for="celular">Confirme a nova Senha</label>
                 </div>
               </div>
               
               <div class="col-12 px-2">
               <button type="submit"
                class="btn btn-primary w-100 rounded-3 text-white shadow-sm mt-4"
                style="height: 55px; font-weight: 600; font-size: 16px; background-color: #0d9488; border-color: #0d9488;"
                x-bind:disabled="loading">
                  <template x-if="loading">
                    <span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span>
                  </template>
                  <template x-if="!loading">
                    <i class="bi bi-check-circle me-2"></i>
                  </template>
                  <span>Salvar</span>
                </button>
               </div>
             </form><!--end form-->

          </div>
        </div>
    </div>
  <!--end to page content-->


@endsection

@push('scripts')
    <script>
        const routePerfilUpdate = @js(route('app.usuario.alterar-acao'));
    </script>
    <script src="{{ asset('js/app_rpclinica/senha.js') }}"></script>
@endpush
