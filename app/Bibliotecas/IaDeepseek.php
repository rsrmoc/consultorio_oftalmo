<?php

namespace App\Bibliotecas;
use Illuminate\Support\Facades\DB;


class IaDeepseek {

    public $chaveApi;
    public $urlApi;

    public function __construct()
    {
        $this->chaveApi = env('DEEPSEEK_API_KEY');
        $this->urlApi = env('DEEPSEEK_API_URL');
    }

	public function chat($instrucaoSistema, $textoConversa) {

        if(empty($this->chaveApi) || empty($this->urlApi) ) {
            return (object)["status" => false, "erro" => "Parâmetros insuficientes para a requisição."];
        }

        try {

            $dadosRequisicao = [
                "model" => "deepseek-chat",
                "messages" => [
                    [
                        "role" => "system",
                        "content" => $instrucaoSistema
                    ],
                    [
                        "role" => "user",
                        "content" => $textoConversa
                    ]
                ],
                "response_format" => [
                    "type" => "json_object"
                ],
                "stream" => false
            ];

            $cabecalhosRequisicao = [
                "Content-Type: application/json",
                "Authorization: Bearer " . $this->chaveApi
            ];

            $sessaoCurl = curl_init();

            curl_setopt($sessaoCurl, CURLOPT_URL, $this->urlApi);
            curl_setopt($sessaoCurl, CURLOPT_POST, true);
            curl_setopt($sessaoCurl, CURLOPT_POSTFIELDS, json_encode($dadosRequisicao));
            curl_setopt($sessaoCurl, CURLOPT_HTTPHEADER, $cabecalhosRequisicao);
            curl_setopt($sessaoCurl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($sessaoCurl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($sessaoCurl, CURLOPT_SSL_VERIFYHOST, false);

            $respostaApi = curl_exec($sessaoCurl);
            $erroCurl = curl_error($sessaoCurl);
            curl_close($sessaoCurl);

            if ($erroCurl) {
                return (object)["status" => false, "erro" => "Erro de conexão: " . $erroCurl];
            }

            $jsonDecodificado = json_decode($respostaApi, true);

            return (object)["status" => true, "retorno" => $jsonDecodificado['choices'][0]['message']['content'] ?? null];

        } catch (\Exception $e) {
           return (object)["status" => false, "erro" => "Erro interno: " . $e->getMessage()];
        }


	}



}

