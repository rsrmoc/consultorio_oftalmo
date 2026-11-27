<?php

namespace App\Bibliotecas;

use Exception;


class ApiWapi {

   public function qrCode($TOKEN,$URL,$parametros = []) {
      try {

         $endpoint = rtrim($URL, '/') . '/v1/instance/qr-code';
         if (!empty($parametros)) {
            $endpoint .= '?' . http_build_query($parametros);
         }

         $ch = curl_init($endpoint);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
         curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $TOKEN
         ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
         $response = curl_exec($ch);
         $erroCurl = curl_error($ch);
         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
         curl_close($ch);

         if ($response === false) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_curl' => $erroCurl,
               'response' => null,
            ];
         }

         $data = json_decode($response, true);

         if (json_last_error() !== JSON_ERROR_NONE) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_json' => json_last_error_msg(),
               'response' => $response,
            ];
         }

         return [
            'retorno' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'dados' => $data,
            'response' => $response,
         ];

      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e->getMessage()];

      }

   }


   public function statusInstance($TOKEN,$URL,$parametros = []) {
      try {

         $endpoint = rtrim($URL, '/') . '/v1/instance/status-instance';
         if (!empty($parametros)) {
            $endpoint .= '?' . http_build_query($parametros);
         }

         $ch = curl_init($endpoint);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
         curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $TOKEN
         ]);
         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

         $response = curl_exec($ch);
         $erroCurl = curl_error($ch);
         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
         curl_close($ch);

         if ($response === false) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_curl' => $erroCurl,
               'response' => null,
            ];
         }

         $data = json_decode($response, true);

         if (json_last_error() !== JSON_ERROR_NONE) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_json' => json_last_error_msg(),
               'response' => $response,
            ];
         }

         return [
            'retorno' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'dados' => $data,
            'response' => $response,
         ];


      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e->getMessage()];

      }

   }


   public function dadosInstance($TOKEN,$URL,$parametros = []) {
      try {

         $endpoint = rtrim($URL, '/') . '/v1/instance/fetch-instance';
         if (!empty($parametros)) {
            $endpoint .= '?' . http_build_query($parametros);
         }

         $ch = curl_init($endpoint);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
         curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $TOKEN
         ]);
         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

         $response = curl_exec($ch);
         $erroCurl = curl_error($ch);
         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
         curl_close($ch);

         if ($response === false) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_curl' => $erroCurl,
               'response' => null,
            ];
         }

         $data = json_decode($response, true);

         if (json_last_error() !== JSON_ERROR_NONE) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_json' => json_last_error_msg(),
               'response' => $response,
            ];
         }

         return [
            'retorno' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'dados' => $data,
            'response' => $response,
         ];

      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e->getMessage()];

      }

   }

   public function reiniciarInstance($TOKEN,$URL,$parametros = []) {

      try {

         $endpoint = rtrim($URL, '/') . '/v1/instance/restart';
         if (!empty($parametros)) {
            $endpoint .= '?' . http_build_query($parametros);
         }

         $ch = curl_init($endpoint);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
         curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $TOKEN
         ]);
         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

         $response = curl_exec($ch);
         $erroCurl = curl_error($ch);
         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
         curl_close($ch);

         if ($response === false) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_curl' => $erroCurl,
               'response' => null,
            ];
         }

         $data = json_decode($response, true);

         if (json_last_error() !== JSON_ERROR_NONE) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_json' => json_last_error_msg(),
               'response' => $response,
            ];
         }

         return [
            'retorno' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'dados' => $data,
            'response' => $response,
         ];



      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e->getMessage()];

      }

   }

   public function desconectarInstance($TOKEN,$URL,$parametros = []) {

      try {

         $endpoint = rtrim($URL, '/') . '/v1/instance/disconnect';
         if (!empty($parametros)) {
            $endpoint .= '?' . http_build_query($parametros);
         }

         $ch = curl_init($endpoint);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
         curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $TOKEN
         ]);
         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

         $response = curl_exec($ch);
         $erroCurl = curl_error($ch);
         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
         curl_close($ch);

         if ($response === false) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_curl' => $erroCurl,
               'response' => null,
            ];
         }

         $data = json_decode($response, true);

         if (json_last_error() !== JSON_ERROR_NONE) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_json' => json_last_error_msg(),
               'response' => $response,
            ];
         }

         return [
            'retorno' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'dados' => $data,
            'response' => $response,
         ];



      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e->getMessage()];

      }

   }

   public function dadosCelular($TOKEN,$URL,$parametros = []) {

      try {

         $endpoint = rtrim($URL, '/') . '/v1/instance/device';
         if (!empty($parametros)) {
            $endpoint .= '?' . http_build_query($parametros);
         }

         $ch = curl_init($endpoint);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
         curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $TOKEN
         ]);
         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

         $response = curl_exec($ch);
         $erroCurl = curl_error($ch);
         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
         curl_close($ch);

         if ($response === false) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_curl' => $erroCurl,
               'response' => null,
            ];
         }

         $data = json_decode($response, true);

         if (json_last_error() !== JSON_ERROR_NONE) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_json' => json_last_error_msg(),
               'response' => $response,
            ];
         }

         return [
            'retorno' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'dados' => $data,
            'response' => $response,
         ];



      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e->getMessage()];

      }

   }

   public function localizacaoInstance($TOKEN,$URL,$parametros = []) {

      try {

         $endpoint = rtrim($URL, '/') . '/v1/message/send-location?instanceId=LITE-DUIR4J-8H1TC5';
         $payload = json_encode($parametros);

         if ($payload === false) {
            return [
               'retorno' => false,
               'http_code' => 0,
               'erro_json' => json_last_error_msg(),
               'response' => null,
            ];
         }

         $ch = curl_init($endpoint);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
         curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $TOKEN
         ]);
         curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

         $response = curl_exec($ch);
         $erroCurl = curl_error($ch);
         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
         curl_close($ch);

         if ($response === false) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_curl' => $erroCurl,
               'response' => null,
            ];
         }

         $data = json_decode($response, true);

         if (json_last_error() !== JSON_ERROR_NONE) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_json' => json_last_error_msg(),
               'response' => $response,
            ];
         }

         return [
            'retorno' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'dados' => $data,
            'response' => $response,
         ];



      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e->getMessage()];

      }

   }

   public function msgInstance($TOKEN,$URL,$parametros = []) {

      try {

         $endpoint = rtrim($URL, '/') . '/v1/message/send-text?instanceId=LITE-DUIR4J-8H1TC5';
         $payload = json_encode($parametros);

         if ($payload === false) {
            return [
               'retorno' => false,
               'http_code' => 0,
               'erro_json' => json_last_error_msg(),
               'response' => null,
            ];
         }

         $ch = curl_init($endpoint);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
         curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
         curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $TOKEN
         ]);
         curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

         $response = curl_exec($ch);
         $erroCurl = curl_error($ch);
         $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
         curl_close($ch);

         if ($response === false) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_curl' => $erroCurl,
               'response' => null,
            ];
         }

         $data = json_decode($response, true);

         if (json_last_error() !== JSON_ERROR_NONE) {
            return [
               'retorno' => false,
               'http_code' => $httpCode,
               'erro_json' => json_last_error_msg(),
               'response' => $response,
            ];
         }

         return [
            'retorno' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'dados' => $data,
            'response' => $response,
         ];



      } catch (Exception $e) {

         return ['retorno'=>false,'dados'=>$e->getMessage()];

      }

   }
}

