<?php

namespace App\Http\Controllers\rpclinica;

use App\Bibliotecas\ApiWaMe;
use App\Bibliotecas\Assas;
use App\Http\Controllers\Controller;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\AssasLog;
use App\Model\rpclinica\AssasModelo;
use App\Model\rpclinica\CartaoCredito;
use App\Model\rpclinica\CartaoFatura;
use App\Model\rpclinica\Categoria;
use App\Model\rpclinica\ConfigGeral;
use App\Model\rpclinica\ContaBancaria;
use App\Model\rpclinica\DocumentoBoleto;
use App\Model\rpclinica\Empresa;
use App\Model\rpclinica\Evento;
use App\Model\rpclinica\FinanceiroConfig;
use App\Model\rpclinica\FormaPagamento;
use App\Model\rpclinica\Fornecedor;
use App\Model\rpclinica\Marca;
use App\Model\rpclinica\Motivo as RpclinicaMotivo;
use App\Model\rpclinica\Setores;
use App\Model\rpclinica\Turma;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class CobrancasAssas extends Controller
{

    public function index(Request $request)
    {
        $url =$_SERVER['REQUEST_SCHEME'].'://'.$_SERVER['HTTP_HOST'];
        $modelos = AssasModelo::orderBy('cd_modelo', 'desc')->get();
        return view("rpclinica.cobrancas_assas.lista", compact("request", "modelos", "url"));
    }

    public function json(Request $request)
    {

        $api = new Assas();
        $dados['status'] =  "PENDING,OVERDUE";

        $query = $api->rotinaCobranca(0, '2020-09-01', date('Y-m-d', strtotime('+30 days')), $dados);
        $boletosCliente = [];
        $valoresCliente = [];
        $boletosAbertos = [];
        $Clientes = [];


        foreach ($query ?? [] as $item) {
            $valoresCliente[$item->customer][] = $item->value;
            $boletosCliente[$item->customer][$item->id] = [
                'id' => $item->id,
                'customer' => $item->customer,
                'dueDate' => $item->dueDate,
                'dateCreated' => $item->dateCreated,
                'description' => $item->description,
                'invoiceUrl' => $item->invoiceUrl,
                'billingType' => $item->billingType,
                'value' => $item->value,
                'bankSlipUrl' => $item->bankSlipUrl
            ];
            $boletosAbertos[] = [
                'id' => $item->id,
                'customer' => $item->customer,
                'dueDate' => $item->dueDate,
                'dateCreated' => $item->dateCreated,
                'description' => $item->description,
                'invoiceUrl' => $item->invoiceUrl,
                'billingType' => $item->billingType,
                'value' => $item->value,
                'bankSlipUrl' => $item->bankSlipUrl
            ];
        }

        $queryClientes = $api->getClientes();
        foreach ($queryClientes  ?? [] as $item) {
            $Clientes[] = [
                'id' => $item->id,
                'name' => $item->name,
                'cpfCnpj' => $item->cpfCnpj,
                'dateCreated' => $item->dateCreated,
                'personType' => $item->personType,
                'email' => $item->email ?? '',
                'mobilePhone' => $item->mobilePhone ?? '',
                'phone' => $item->phone ?? '',
                'boletos_abertos' => count($valoresCliente[$item->id] ?? []),
                'boletos_valor' => array_sum($valoresCliente[$item->id] ?? []),
                'boletos' => $boletosCliente[$item->id] ?? []
            ];
        }


        return response()->json([
            'clientes' => $Clientes,
            'boletos_abertos' => $boletosAbertos,
            'boletos_cliente' => $boletosCliente,
            'valores_cliente' => $valoresCliente,
        ]);

    }

    public function updateCliente(Request $request, $id)
    {

        $api = new Assas();
        $dados['email'] = $request->input('email') ?? '';
        $dados['mobilePhone'] = $request->input('celular') ?? '';
        $dados['notificationDisabled'] =   true;
        $retorno = $api->putClientes($id, $dados);
        return response()->json(['retorno' => $retorno]);

    }

    public function addCliente(Request $request)
    {
        $api = new Assas();
        $dados['name'] = $request->input('nome') ?? '';
        $dados['cpfCnpj'] = $request->input('cpf') ?? '';
        $dados['email'] = $request->input('email') ?? '';
        $dados['mobilePhone'] = $request->input('celular') ?? '';
        $retorno = $api->postClientes($dados);
        return response()->json(['retorno' => $retorno]);
    }

    public function jsonCobranca(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dti' => 'required|date',
            'dtf' => 'required|date',
            'tipo' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }
        $api = new Assas();
        $dados['cliente'] = $request->input('cliente') ?? '';
        $dados['status'] = $request->input('status') ?? '';
        $dados['tipoData'] = $request->input('tipo') ?? '';
        $query = $api->rotinaCobranca(0, $request->input('dti'), $request->input('dtf'), $dados);

        $clientes = [];
        foreach ($api->getClientes() ?? [] as $cliente) {
            $clientes[$cliente->id] = $cliente;
        }

        $cobrancas = [];
        foreach ($query ?? [] as $item) {
            $cliente = $clientes[$item->customer] ?? null;
            $status = $item->status;
            switch ($item->status) {
                case 'CONFIRMED':
                    $status  = '<span class="label label-primary action-ver-cobranca" style="font-size: 11px; cursor: pointer;">Confirmado</span>';
                    break;
                case 'RECEIVED_IN_CASH':
                    $status  = '<span class="label label-info action-ver-cobranca" style="font-size: 11px; cursor: pointer;">Dinheiro</span>';
                    break;
                case 'RECEIVED':
                    $status  = '<span class="label label-received action-ver-cobranca" style="font-size: 11px; cursor: pointer;">Recebido</span>';
                    break;
                case 'OVERDUE':
                    $status  = '<span class="label label-danger action-ver-cobranca" style="font-size: 11px; cursor: pointer;">Vencido</span>';
                    break;
                case 'PENDING':
                    $status  = '<span class="label label-pendente action-ver-cobranca" style="font-size: 11px; cursor: pointer;">Pendente</span>';
                    break;
            }
            $cobrancas[] = [
                'id' => $item->id,
                'paymentDate' => ($item->status == 'RECEIVED') ? formatDate($item->paymentDate, 'd/m/Y') : '--',
                'customer' => $cliente->name ?? '',
                'cpfCnpj' => $cliente->cpfCnpj ?? '',
                'invoiceNumber' => $item->invoiceNumber ?? '',
                'nossoNumero' => $item->nossoNumero ?? '',
                'dueDate' => formatDate($item->dueDate, 'd/m/Y'),
                'status' => $status,
                'cd_status' => $item->status,
                'value' => $item->value,
                'bankSlipUrl' => $item->bankSlipUrl ?? '',

            ];
        }

        return response()->json(['cobrancas' => $cobrancas]);
    }

    public function quitarCobranca(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'value' => 'required',
            'paymentDate' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        $api = new Assas();
        $dados = [
            'paymentDate' => $request->input('paymentDate'),
            'value' => $request->input('value'),
            'notifyCustomer' => false,
        ];
        $result = $api->postConfirmarPagCobranca($request->input('id'), $dados);

        return response()->json(['result' => $result ?? []]);

    }

    public function deleteCobranca(Request $request,$id)
    {

        $api = new Assas();
       // $result = $api->deleteCobranca($id);

        return response()->json(['result' => $result ?? []]);

    }

    public function enviarCobranca(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'boleto' => 'required|array|min:1',
            'conteudo' => 'required|max:2048',
            'enviar_boleto' => 'nullable'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        foreach ($request->input('boleto') as $boleto) {


            AssasLog::create([
                'tipo' => 'boleto',
                'id' => $boleto,
                'conteudo' => $request->input('conteudo'),
                'sn_file' => $request->input('enviar_boleto', 'N'),
                'status' => 'A'
            ]);
        }
        return redirect()->back()->with('success', 'Cobranças enviadas com sucesso.');

    }

    public function enviarCobrancaCliente(Request $request)
    {


    }

    public function rotina(Request $request)
    {

        $api = new Assas();
        $ApiWaMe = new ApiWaMe();
        $query = AssasLog::where('status', 'A')->get();
        foreach ($query as $log) {

            if($log->tipo=='boleto'){
                $id= null;
                $status = 'E';
                $msg = $api->getIdCobranca($log->id ?? '');
                $dados['msg'] = $msg['dados'] ?? [];
                $Cliente = $api->getIdClientes($dados['msg']['customer'] ?? '');
                $Cliente['dados']['mobilePhone'] = '38988281639';
                if($Cliente['dados']['mobilePhone']){


                    $variaveis = array('@NmCliente','@RelacaoBoletos');
                    $valores = array($Cliente['dados']['name'],'');
                    $texto = str_replace($variaveis, $valores, $log->conteudo);
                    if($log->sn_file == 'S'){
                        echo  $conteudo = base64_encode(file_get_contents($dados['msg']['bankSlipUrl']));
                        $retorno = $ApiWaMe->sendDocBase64('55'.$Cliente['dados']['mobilePhone'],$texto,$conteudo,'application/pdf','86xa6592c3536');
                        $retorno = json_decode($retorno['dados'] ?? []);
                    }else{
                        $retorno = $ApiWaMe->sendText('55'.$Cliente['dados']['mobilePhone'], $texto, '86xa6592c3536');
                        $retorno = json_decode($retorno['dados'] ?? []);
                    }
                    $mensagem = $retorno->message ?? '' ;
                    if($retorno->status == 200){
                        $id= $retorno->id;
                        $status = 'F';
                    }

                }else{
                    $status = 'E';
                    $mensagem = 'Celular não encontrado';
                }
            }

            if($log->tipo=='cliente'){

                $Cliente = $api->getIdClientes($log->id ?? '');
                $Cliente['dados']['mobilePhone'] = '38988281639';
                if($Cliente['dados']['mobilePhone']){

                    $Titulo = "Olá " . mb_convert_case((substr($Cliente['dados']['name'],0,20) ?? ''), MB_CASE_TITLE, "UTF-8")."\n\n";
                    $retorno = $ApiWaMe->sendText('55'.$Cliente['dados']['mobilePhone'], $Titulo.$log->conteudo, '86xa6592c3536');
                        $retorno = json_decode($retorno['dados'] ?? []);
                    $mensagem = $retorno->message ?? '' ;
                    if($retorno->status == 200){
                        $id= $retorno->id;
                        $status = 'F';
                    }

                }else{
                    $status = 'E';
                    $mensagem = 'Celular não encontrado';
                }

            }

            AssasLog::where('cd_log',$log->cd_log)->update([
                'celular' => $Cliente['dados']['mobilePhone'] ?? null,
                'cliente' => $dados['msg']['customer'] ?? null,
                'nm_cliente' => $Cliente['dados']['name'] ?? null,
                'status' => $status ?? 'C',
                'id_whast' => $id ?? null,
                'obs' => $mensagem ?? null,
                'dt_vencimento' => $dados['msg']['dueDate'] ?? null,
                'valor' => $dados['msg']['value'] ?? null,
                'dt_envio' => now()
            ]);

            dd($retorno);
        }

    }

    public function qr_code(Request $request)
    {

        $ApiWaMe = new ApiWaMe();
        //$ApiWaMe->sendText('5538988281639','Teste de mensagem','86xa6592c3536');
        $result = $ApiWaMe->getInstance('86xa6592c3536','POST');
        $retorno = json_decode($result['dados'] ?? []);
        return response()->json(['retorno' => $retorno ?? [], 'request' => $request->all()]);

    }

    public function envios(Request $request)
    {

        $retorno = AssasLog::where( DB::raw("date(ifnull(dt_envio,created_at))"), '>=', $request->input('dti'))
            ->where(DB::raw("date(ifnull(dt_envio,created_at))"), '<=', $request->input('dtf'));
        if($request->input('cliente')){
           $retorno =  $retorno ->whereRaw("upper(cliente) like '%" .strtoupper($request->input('cliente')) ."%'");
        }
        if($request->input('status')){
           $retorno =  $retorno ->where('status', $request->input('status'));
        }

        $retorno =  $retorno ->selectRaw(" cd_log, tipo, DATE_FORMAT(dt_envio,'%d/%m/%Y') as dt_envio, nm_cliente, celular,  DATE_FORMAT(dt_vencimento,'%d/%m/%Y') as dt_vencimento, FORMAT(valor, 2, 'pt_BR') as  valor,
        obs, conteudo, case when sn_file is null then 'Não' when sn_file = 'N' then 'Não' else 'Sim' end as sn_file,
        case when status = 'A' then '<span class=\"label label-pendente action-ver-cobranca\" style=\"font-size: 11px; cursor: pointer;\">Aguardando</span>'
             when status = 'F' then '<span class=\"label label-received action-ver-cobranca\" style=\"font-size: 11px; cursor: pointer;\">Enviado</span>'
             when status = 'E' then '<span class=\"label label-danger action-ver-cobranca\" style=\"font-size: 11px; cursor: pointer;\">Erro</span>'
             else 'Desconhecido' end as status")
        ->get();

        return response()->json(['retorno' => $retorno ?? [], 'request' => $request->all() ?? []]);

    }

    public function create_modelo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|',
            'conteudo' => 'required|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 400);
        }

        if(!$request['cd_modelo']){

            AssasModelo::create([
                'nm_modelo' => $request->input('nome'),
                'conteudo' => $request->input('conteudo'),
                'cd_usuario' => auth()->id(),
            ]);

        }else{
            AssasModelo::where('cd_modelo', $request['cd_modelo'])->update([
                'nm_modelo' => $request->input('nome'),
                'conteudo' => $request->input('conteudo'),
                'cd_usuario' => auth()->id(),
            ]);
        }

        $retorno = AssasModelo::orderBy('cd_modelo', 'desc')->get();
        return response()->json(['retorno' => $retorno ?? [], 'request' => $request->all() ?? []]);

    }

    public function deleteModelo(Request $request, AssasModelo $modelo)
    {
        $modelo->delete();
        $retorno = AssasModelo::orderBy('cd_modelo', 'desc')->get();
        return response()->json(['retorno' => $retorno ?? [], 'request' => $request->all() ?? []]);

    }

    public function sendCliente(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'cliente' => 'required|array|min:1',
            'conteudo' => 'required|max:2048',
            'enviar_boleto' => 'nullable'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $api = new Assas();
        $dados['status'] =  "PENDING,OVERDUE";

        foreach ($request->input('cliente') as $cliente) {

            $dados['cliente'] = $cliente;
            $query = $api->rotinaCobranca(0, '2020-09-01', date('Y-m-d', strtotime('+30 days')), $dados);
            $dadosCliente = $api->getIdClientes($cliente ?? '');
            $NomeCliente = $dadosCliente['dados']['name'] ?? '';
            $dadosBoletos = '';
            foreach($query ?? [] as $boleto) {

                if($boleto->dueDate<=date('Y-m-d')){
                    $dadosBoletos .= "\r\n" . ' ❌ *Vencimento: ' .  date('d/m/Y', strtotime($boleto->dueDate)) . ' = R$ ' . number_format($boleto->value, 2, ',', '.')."*";
                }else{
                    $dadosBoletos .= "\r\n" . ' 📆 *Vencimento: ' .  date('d/m/Y', strtotime($boleto->dueDate)) . ' = R$ ' . number_format($boleto->value, 2, ',', '.')."*";
                }
            }
            $variaveis = array('@NmCliente','@RelacaoBoletos');
            $valores = array($NomeCliente,$dadosBoletos);
            $texto = str_replace($variaveis, $valores, $request->input('conteudo'));


            AssasLog::create([
                'tipo' => 'cliente',
                'id' => $cliente,
                'conteudo' => $texto,
                'sn_file' => 'N',
                'status' => 'A'
            ]);
        }
        return response()->json(['retorno' => $retorno ?? [], 'request' => $request->all() ?? []]);

    }



}
