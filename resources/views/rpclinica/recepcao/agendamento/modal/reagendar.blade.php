<form x-on:submit.prevent="pesquisaHorario" id="form-reagendamento">
    <div class="row">
        <input type="hidden" name="agenda[]" x-bind:value="modalAgenda.cd_agenda" />
        <div class="col-md-4">
            <label>Agenda: <span class="red normal">*</span></label>
            <input type="text" name="nm_agenda" x-bind:value="modalAgenda.nm_agenda" readonly class="form-control " />
        </div>
        <div class="col-md-2">
            <label>Data do Agendamento: <span class="red normal">*</span></label>
            <input type="date" x-bind:value="modalAgenda.dt_agenda" name="dt_agenda" readonly
                class="form-control center" />
        </div>
        <div class="col-md-1">
            <label>Horario: <span class="red normal">*</span></label>
            <input type="text" readonly x-bind:value="modalAgenda.hr_inicio" class="form-control center " />
        </div>
        <div class="col-md-2">
            <label>Data Inicial: <span class="red normal">*</span></label>
            <input type="date" name="dti"  class="form-control " />
        </div>
        <div class="col-md-2">
            <label>Data Final: <span class="red normal">*</span></label>
            <input type="date" name="dtf"   class="form-control " />
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-success" style="margin-top: 23px;"> <span
                    class="glyphicon glyphicon-search" aria-hidden="true"></span>
            </button>
        </div>

    </div>
</form>
<br>
<template x-if="horariosDisponiveis">
    <template x-for="(linhaData, indexaData) in horariosDisponiveis">
        <template x-if="linhaData.agendas">

            <table class="table">
                <thead>
                    <tr class="active">
                        <th class="text-center" style=" font-size: 1.3em; font-style: italic; font-weight: 500; "
                            x-html="linhaData.titulo"> </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="row">
                                <template x-for="(linhaAgenda, indexAgenda) in linhaData.agendas">
                                    <div class="col-md-6 ">
                                        <template x-if="linhaAgenda.horarios">

                                            <div class="panel panel-default"
                                                style="margin-top: 1.5em; margin-bottom: 0; border: 1px solid #ddd !important">
                                                <div class="panel-heading" style="    padding: 10px; height: auto;">
                                                    <h3 class="panel-title">
                                                        <span
                                                            style=" font-size: 1em; font-style: italic; font-weight: 500; "
                                                            x-html="linhaAgenda.titulo_agenda"></span>
                                                    </h3>
                                                </div>
                                                <div class="panel-body" style="padding-top: 1.5em">
                                                    <div class="row">
                                                        <template
                                                            x-for="(linhaHorarios, indexHorario) in linhaAgenda.horarios">
                                                            <div class="col-xs-4 col-sm-2 col-md-2 linhaHorarios"
                                                                style="margin-bottom: 5px;">
                                                                <button type="button"
                                                                    class="btn btn-success btn-rounded"
                                                                    x-on:click="reagendarHorario(linhaHorarios)"
                                                                    x-text="linhaHorarios.hr_start"></button>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>

                                        </template>

                                    </div>
                                </template>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

        </template>
    </template>
</template>
<template x-if="horariosDisponiveis == ''">
    <div class="row">
        <div class="col-md-12" style="text-align: center;">
            <br>
            <img src="{{ asset('assets/images/calendario_disponivel.png') }}"
                style="display:block;margin:0 auto;max-width:100%;opacity: 70%;padding-bottom: 8px;">
            <h3 style="font-style: italic">#Não existe horario disponível</h3>
        </div>
    </div>
</template>
