<?php

use App\Http\Controllers\rpclinica\Agendamentos;
use App\Http\Middleware\AuthAppBusiness;
use App\Http\Middleware\GuestAppBusiness;
use App\Http\Middleware\PrimeiroAcessoApp;
use App\Http\Middleware\VerifyAppBusiness;
use App\Http\Controllers\rpclinica\ProducaoMedica as ProducaoMedicaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('app.inicial');
});

Route::get('login', 'Login@index')->name('app.login')
    ->middleware([VerifyAppBusiness::class, GuestAppBusiness::class]);

Route::post('login-action', 'Login@login')->name('app.login.action');
Route::get('agendamento-externo', 'AgendamentoExterno@index')->name('app.agendamento.externo');
Route::any('agendamento-externo-datas', 'AgendamentoExterno@json_calendarios')->name('app.agendamento.externo.datas');
Route::any('agendamento-externo-horarios', 'AgendamentoExterno@json_horarios')->name('app.agendamento.externo.horarios');
Route::any('agendamento-externo-data_horarios', 'AgendamentoExterno@ShowAgendamentoAvanc')->name('app.agendamento.externo.data_horarios');
Route::post('agendamento-externo-store', 'AgendamentoExterno@store')->name('app.agendamento.externo.store');



Route::middleware([VerifyAppBusiness::class, AuthAppBusiness::class, PrimeiroAcessoApp::class])->group(function() {

    Route::post('logout', 'Login@logout')->name('app.logout');
    Route::get('logout', 'Login@logout')->name('app.logout');

    Route::get('inicial', 'Inicial@index')->name('app.inicial');

    Route::get('alterar-senha', 'Inicial@alterar')->name('app.usuario.alterar');
    Route::post('usuario-alterar-acao', 'Inicial@updateSenha')->name('app.usuario.alterar-acao');

    /* Paciente */
    Route::get('paciente', 'Paciente@index')->name('app.paciente');
    Route::get('paciente-add', 'Paciente@create')->name('app.paciente.add');
    Route::get('paciente-edit/{idPaciente}', 'Paciente@edit')->name('app.paciente.edit');
    Route::get('paciente-hist/{idPaciente}', 'Paciente@hist')->name('app.paciente.hist');
    Route::get('paciente-doc/{idPaciente}', 'Paciente@doc')->name('app.paciente.doc');

    /* Agendamento */
    Route::get('agendamento', 'Agendamento@index')->name('app.agendamento');

    /* Escala */
    Route::get('escala', 'Escala@index')->name('app.escala');

    /* Escala localidade */
    Route::get('escala-localidade', 'EscalaLocalidade@index')->name('app.escala.localidade');
    Route::get('escala-localidade-xls', 'EscalaLocalidade@xls')->name('app.escala.localidade.xls');
    Route::get('escala-localidade-tela-xls', 'EscalaLocalidade@tela_xls')->name('app.escala.localidade.tela.xls');
    Route::post('escala-localidade-gerar-xls', 'EscalaLocalidade@gerar_xls')->name('app.escala.localidade.gerar.xls');

    /* Consultorio */
    Route::get('consultorio', 'Consultorio@index')->name('app.consultorio');
    Route::get('consultorio-consulta/{idAgendamento}', 'Consultorio@consulta')->name('app.consultorio.consulta');
    Route::get('assinar', 'Consultorio@assinar_doc')->name('app.assinar');

    /* Perfil */
    Route::get('perfil', 'Perfil@index')->name('app.perfil');

    /* Disponibilidade */
    Route::get('disponibilidade', 'Disponibilidade@index')->name('app.disponibilidade');

    /* Producao */
    Route::get('producao', 'Producao@index')->name('app.producao');
    Route::get('producao-medica-documento/{EscalaRepasse}', [ProducaoMedicaController::class, 'documento_pdf'])->name('app.prod.med.doc');

    /* Permissão */
    Route::get('not-permission', 'Inicial@permission')->name('app.permission');

    /* Página não encontrada */
    Route::get('not-found', 'Inicial@notFound')->name('app.not-found');

    /* Indicadores */
    Route::get('indicadores', 'Indicadores@consultorio')->name('app.indicadores');
    Route::get('indicadores-escalas', 'Indicadores@index')->name('app.indicadores.escalas');

    Route::prefix('api')->group(function() {

        /* Perfil */
        Route::post('perfil-update', 'Perfil@saveProfile')->name('app.api.perfil-update');

        /* Agendamento */
        Route::post('agendamentos', 'Agendamento@agendamentos')->name('app.api.agendamentos');
        Route::post('agendamentos-datas', 'Agendamento@getDatesWithEvents')->name('app.api.agendamentos-datas');

        /* Escala */
        Route::post('escalas', 'Escala@escalas')->name('app.api.escalas');
        Route::post('escalas-datas', 'Escala@getDatesWithEvents')->name('app.api.escalas-datas');
        Route::post('escalas/confirmar', 'Escala@confirmarEscala')->name('app.api.escalas-confirmar');
        Route::post('escalas/confirmar-qtde', 'Escala@confirmarQtde')->name('app.api.escalas-confirmar-qtde');

        /* Escala Localidade */
        Route::post('escalas-localidade', 'EscalaLocalidade@escalas')->name('app.api.escalas.localidade');
        Route::post('escalas-localidade-datas', 'EscalaLocalidade@getDatesWithEvents')->name('app.api.escalas.localidade-datas');
        Route::post('escalas-localidade/confirmar-qtde', 'EscalaLocalidade@confirmarQtde')->name('app.api.escalas.localidade-confirmar-qtde');

        /* Disponibilidade */
        Route::post('disponibilidade-save', 'Disponibilidade@save')->name('app.api.disponibilidade-save');
        Route::get('disponibilidade-get', 'Disponibilidade@getDates')->name('app.api.disponibilidade-get');
        Route::delete('disponibilidade-delete', 'Disponibilidade@deleteDates')->name('app.api.disponibilidade-delete');

        /* Produção */
        Route::post('producoes', 'Producao@getProducoes')->name('app.api.producoes');
        Route::post('repasse/confirmar', 'Producao@confirmarRepasse')->name('app.api.repasse.confirmar');

        /* Documentos */
        Route::post('documentos', 'Consultorio@documentos');

        /* Pacientes */
        Route::post('paciente-add', 'Paciente@createPaciente');
        Route::get('paciente-list', 'Paciente@pacientesLista');
        Route::post('paciente-edit/{idPaciente}', 'Paciente@updatePaciente');
        Route::post('paciente-add-doc', 'Paciente@saveDocPaciente');

        /* Consultório */
        Route::post('consulta-paciente-historico', 'Consultorio@consultaPacienteHistorico')->name('app.api.consulta-paciente-historico');
        Route::post('consulta-paciente-anamnese', 'Consultorio@consultaPacienteAnamnese')->name('app.api.consulta-paciente-anamnese');
        Route::post('consulta-paciente-alertas', 'Consultorio@consultaPacienteAlertas')->name('app.api.consulta-paciente-alertas');
        Route::post('consulta-paciente-doc', 'Consultorio@consultaPacienteDoc')->name('app.api.consulta-paciente-doc');
        Route::get('consulta-docs/{cdAgendamento}', 'Consultorio@consultaDocumentosLista')->name('app.api.consulta-docs');
        Route::post('consulta-finalizar/{idAgendamento}', 'Consultorio@finalizarConsulta')->name('app.api.consulta-finalizar');

    });
});

Route::get('doc/download/{cdDoc}', 'Consultorio@downloadDoc');
