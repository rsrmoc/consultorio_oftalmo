<?php

namespace App\Bibliotecas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class Assas extends Controller
{

    public $ASAS_URL = null;
    public $ASAS_TOKEN = null;
    public $USER_AGENT = null;

    public function __construct()
    {
        set_time_limit(0);
        date_default_timezone_set('America/Sao_Paulo');
        $dados = DB::table('assas_api')->where('id', 'asaas')->first();

        if($dados){
            $this->ASAS_URL =   $dados->url;
            $this->ASAS_TOKEN = $dados->api;
            $this->USER_AGENT = $dados->UserAgent;
        }
    }

    function requestDefault($url, $dados, $tipo)
    {

        if(empty($this->ASAS_URL)){
            return (array('status' => false, 'Motivo' => 'URL do token não configurada'));
        }

        if(empty($this->ASAS_TOKEN)){
            return (array('status' => false, 'Motivo' => 'Token não configurado'));
        }

        $curl = curl_init();
        if ($tipo == 'GET') {
            $dados = '';
        }

        curl_setopt_array($curl, [
            CURLOPT_URL => $this->ASAS_URL . $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "$tipo",
            CURLOPT_POSTFIELDS => $dados,
            CURLOPT_HTTPHEADER => [
                "accept: application/json",
                'access_token:   ' . $this->ASAS_TOKEN . '',
                "content-type: application/json",
                "User-Agent: " . $this->USER_AGENT . ""
            ],
        ]);

        $protocol = (isset($_SERVER['HTTP_CF_VISITOR'])) ? 'https' : 'http';
        if ($protocol == 'http') {
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        }

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($httpcode == 401) {

            return (array('status' => false, 'Motivo' => 'Sem autorizacao'));
        } else {

            $retorno = json_decode($response);
            if (isset($retorno->errors)) {
                return array('status' => false, 'Motivo' => $retorno->errors[0]->description);
            } else {
                $array['status'] = true;
                $array['dados'] = get_object_vars(json_decode($response));
                $array['retorno'] = $response;
                return  $array;
            }
        }
    }

    function getExtrato($Tipo,$Dti,$Dtf){

		// identificação dos campos possiveis https://docs.asaas.com/reference/recuperar-informacoes-de-pagamento-de-uma-cobranca
        return $this->requestDefault('financialTransactions?'.'offset='.$Tipo.'&limit=100&startDate='.$Dti.'&finishDate='.$Dtf.'&order=asc','','GET');

	}

    function getCobrancas($Tipo,$Dti,$Dtf){
        return $this->requestDefault('payments?billingType=BOLETO&status=PENDING&'.'offset='.$Tipo.'&limit=100&dueDate[ge]='.$Dti.'&dueDate[le]='.$Dtf.'&order=asc','','GET');
    }

    function queryCobrancas($Dti,$Dtf){
        $retorno = [];
        $api = new Assas();
        $linha = 0;
        do{
            $query = $api->getCobrancas($linha,$Dti,$Dtf);
            $retorno = array_merge($retorno, $query['dados']['data']);
            $linha = ($linha + 100);
        }while($linha <= ($query['dados']['totalCount'] + 100));
        return $retorno;
    }

    function rotinaCobranca($Tipo=0,$Dti,$Dtf,$dados=[]){
        $billingType = '';
        if(isset($dados['billingType'])){
            $billingType = $dados['billingType'];
        }
        if(($dados['status'] ?? '') =='ABERTO'){
            $dados['status'] = 'PENDING,OVERDUE';
        }

        $status = '';
        if(($dados['tipoData'] ?? '')=='paymentDate'){
            $dados['status'] = 'RECEIVED'; // Default to paymentDate if not specified
        }
        if($dados['status'] ?? ''){
            $status = $dados['status'];
        }
        $customer = '';
        if($dados['cliente'] ?? ''){
            $customer = '&customer='.$dados['cliente'];
        }
        if(empty($dados['tipoData'])){
            $dados['tipoData'] = 'dueDate'; // Default to dueDate if not specified
        }
        $retorno = [];
        $linha = 0;

        do{
            $query =$this->requestDefault('payments?'.'offset='.$linha.'&limit=100&'.$dados['tipoData'].'[ge]='.$Dti.'&'.$dados['tipoData'].'[le]='.$Dtf.'&billingType='.$billingType.'&status='.$status . $customer .'&order=asc','','GET');
            $retorno = array_merge($retorno, $query['dados']['data']);
            $linha = ($linha + 100);
        }while($linha <= ($query['dados']['totalCount'] + 100));
        return $retorno;

    }

    function getClientes($dados = []){
        $cpfCnpj = '';
        $retorno = [];
        if(isset($dados['cpfCnpj'])){
            $cpfCnpj = $dados['cpfCnpj'];
        }

        if(isset($dados['limit'])){
            $limit = $dados['limit'];
        }else{
            $limit = 100;
        }
        if(isset($dados['offset'])){
            $offset = $dados['offset'];
        }else{
            $offset = 0;
        }

        do{
            $query = $this->requestDefault('customers?'.'cpfCnpj='.$cpfCnpj.'&limit='.$limit.'&offset='.$offset,'','GET');
            $retorno = array_merge($retorno, $query['dados']['data']);
            $offset = ($offset + 100);
        }while($offset <= ($query['dados']['totalCount'] + 100));
        return $retorno;

    }

    function getIdClientes($id){
        return $this->requestDefault('customers/'.$id,'','GET');

    }

    function putClientes($idCliente, $dados){
        return $this->requestDefault('customers/'.$idCliente, json_encode($dados), 'PUT');

    }

    function postClientes($dados){
        return $this->requestDefault('customers/' , json_encode($dados), 'POST');

    }

    function getClientesNotifications($id){
        $limit = 100;
        $offset = 0;
        return $this->requestDefault('customers/'.$id.'/notifications?limit='.$limit.'&offset='.$offset,'','GET');

    }

    function putNotifications($dados){
        return $this->requestDefault('notifications/batch', json_encode($dados), 'PUT');
    }

    function getIdCobranca($id){
        return $this->requestDefault('payments/'.$id,'','GET');

    }

    function postConfirmarPagCobranca($id,$dados){
        return $this->requestDefault('payments/' . $id .'/receiveInCash', json_encode($dados), 'POST');
    }

    function deleteCobranca($id){
        return $this->requestDefault('payments/' . $id , [], 'DELETE');
    }

}
