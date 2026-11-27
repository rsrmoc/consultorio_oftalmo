<?php


namespace App\Http\Controllers\api;

use Api\Wame\WhatsApp;
use App\Bibliotecas\ApiWaMe;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\rpclinica\AgendamentoDocumento;
use App\Http\Requests\rpclinica\procedimento\ProcedimentosRequest;
use App\Model\rpclinica\Agendamento;
use App\Model\rpclinica\AgendamentoDocumentos;
use App\Model\rpclinica\ComunicacaoSend;
use App\Model\rpclinica\Empresa;
use App\Model\rpclinica\Paciente;
use App\Model\rpclinica\Procedimento;
use App\Model\rpclinica\Profissional;
use App\Model\rpclinica\Usuario;
use App\Model\rpclinica\WebhookMessage;
use App\Model\rpclinica\WhastApi;
use App\Model\rpclinica\WhastReceive;
use App\Model\rpclinica\WhastRetornoAgenda;
use App\Model\rpclinica\WhastSend;
use App\Model\rpclinica\WhastSituacao;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Bibliotecas\SimpleXLSX;
use App\Bibliotecas\SimpleXLS;
use App\Model\rpclinica\EscalaMedica;

class Comun extends Controller
{


    public function wame(Request $request){

            dd(mt_rand(300000, 500000),mt_rand(100000, 300000));
            $whatsapp = new ApiWaMe();
            $fone = $whatsapp->presence('553888281639','composing',7);
            usleep(mt_rand(300000, 500000));
            $fone1 = $whatsapp->presence('553888281639','paused',7);
            usleep(mt_rand(300000, 500000));
            $fone2 = $whatsapp->sendTextMessage('553888281639','fasdasdasd',7);
            dd($fone,$fone1,$fone2);


    }

    public function git_pull(Request $request){

        $saida = [];
        $codigoRetorno = 0;

        exec("sudo /scripts/RPclinicOftalmo.sh 2>&1", $saida, $codigoRetorno);

        echo "<pre>";
        echo implode("\n", $saida);
        echo "\n\nCódigo de retorno: " . $codigoRetorno;
        echo "</pre>";

        dd('dfsdf');
        dd('git_pull');

    }

    public function teste(Request $request){

        $query=DB::table('prontuarios_paciente')->select("prontuario","id")->get();
        foreach($query as $item){
            echo "<br> ID: " . ($item->id ?? '----') ."<br><br>  ";
            $string =  $item->prontuario;
            //$string = $string."<br><br>******************************* Importado so sistema Asa ************************************************";
            //DB::table('prontuarios_paciente')->where('id', $item->id)->update(['prontuario' => $string]);
             echo "Prontuário corrigido: " . ($string ?? '----') . "<br><br>";

        }
    }

    public function corrigirCodificacaoTexto($texto)
    {
        if (!is_string($texto) || $texto === '') {
            return $texto;
        }

        // Converte sequencias JSON (\u00e7, \u00e3, etc.) para UTF-8 real.
        $texto = preg_replace_callback('/\\\\u([0-9a-fA-F]{4})/', function ($match) {
            return mb_convert_encoding(pack('H*', $match[1]), 'UTF-8', 'UTF-16BE');
        }, $texto);

        // Remove escapes comuns de JSON mantendo o HTML intacto.
        $texto = str_replace(['\\/', '\\"', "\\'"], ['/', '"', "'"], $texto);

        // Remove sequencias literais de quebra (\r\n, \n\r, \r, \n) e quebras reais.
        // Substitui por espaco para evitar colar palavras durante a limpeza.
        $texto = preg_replace('/(?:\\\\r\\\\n|\\\\n\\\\r|\\\\r|\\\\n)+/', ' ', $texto);
        $texto = preg_replace('/(?:\r\n|\n\r|\r|\n)+/', ' ', $texto);
        $texto = preg_replace('/[ \t]{2,}/', ' ', $texto);

        // Decodifica entidades HTML para evitar caracteres quebrados.
        $texto = html_entity_decode($texto, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Garante UTF-8 quando a origem vier em latin1/windows-1252.
        if (!mb_check_encoding($texto, 'UTF-8')) {
            $texto = mb_convert_encoding($texto, 'UTF-8', 'Windows-1252,ISO-8859-1,UTF-8');
        }

        return $texto;
    }

}
