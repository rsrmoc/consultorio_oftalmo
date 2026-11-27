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
        <h6 class="mb-0 text-slate-700 font-bold uppercase tracking-tight" style="font-size: 11px; margin-top: -5px;">Relação de Escalas Médicas</h6>
    </div>
@endsection




@section('content')

       <style>
           .red {
               color: red;
               padding-left:5px;
           }
       </style>

       <!--start to page content-->
       <div class="page-content p-0" x-data="appPerfil" style="margin-top: -30px !important;">
        <div class="border-0 bg-transparent">
          <div >
             <form method="post" action="{{ route('app.escala.localidade.gerar.xls') }}" class="row g-3 needs-validation px-2" >
               @csrf
                <div class="col-12">
                    <div class="form-floating">
                      <input type="date" class="form-control rounded-3 border-0 shadow-sm" required placeholder="Data Inicial"
                        value="" name="dti">
                      <label for="dti">Data Inicial <span class="red">*</span></label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                      <input type="date" class="form-control rounded-3 border-0 shadow-sm" required placeholder="Data Final"
                        value="" name="dtf">
                      <label for="dtf">Data Final <span class="red">*</span></label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                      <select class="form-control rounded-3 border-0 shadow-sm"  name="tipo_escala"  >
                        <option value="">Todos os Tipos</option>
                        @foreach($tipo as $key => $t)
                            <option value="{{ $t->cd_escala_tipo }}"> {{ $t->nm_tipo_escala }}</option>
                        @endforeach
                      </select>
                      <label for="tipo_escala">Tipo</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                      <select class="form-control rounded-3 border-0 shadow-sm"  name="especialidade"  >
                        <option value="">Todas as Especialidades</option>
                        @foreach($especialidades as $key => $especialidade)
                            <option value="{{ $especialidade->cd_especialidade }}"> {{ $especialidade->nm_especialidade }}</option>
                        @endforeach
                      </select>
                      <label for="especialidade">Especialidade</label>
                    </div>
                </div>

               <div class="col-12 px-2">
               <button type="submit"
                class="btn btn-primary w-100 rounded-3 text-white shadow-sm mt-4"
                style="height: 55px; font-weight: 600; font-size: 16px; background-color: #0d9488; border-color: #0d9488;"
                x-bind:disabled="loading">
                  <i class="bi bi-file-earmark-excel me-2"></i>
                  <span>Gerar XLS</span>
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
        const routePerfilUpdate = @js(route('app.api.perfil-update'));
    </script>
    <script src="{{ asset('js/app_rpclinica/perfil.js') }}"></script>
@endpush
