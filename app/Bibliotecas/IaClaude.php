<?php

namespace App\Bibliotecas;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class IaClaude
{
    public $chaveApi;
    public $urlApi;
    public $versaoApi;
    public $modelo;

    public function __construct()
    {
        $this->chaveApi  = config('services.anthropic.key');
        $this->urlApi    = config('services.anthropic.url');
        $this->versaoApi = config('services.anthropic.version');
        $this->modelo    = 'claude-sonnet-5-5';
    }

    /**
     * Envia uma mensagem para a Claude API e retorna a resposta em texto.
     *
     * @param string|array $conteudo Texto simples, ou array de content blocks
     *                                (ex.: [['type' => 'document', 'source' => [...]], ['type' => 'text', 'text' => '...']])
     * @param string|null $instrucoes Instrução/system prompt opcional (ex.: o que extrair ou resumir)
     * @return string|null
     */
    public function chat($conteudo, string $instrucoes = null)
    {
        $client = new Client();

        $payload = [
            'model' => $this->modelo,
            'max_tokens' => 4096,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $conteudo,
                ],
            ],
        ];

        if ($instrucoes) {
            $payload['system'] = $instrucoes;
        }

        try {
            $response = $client->post($this->urlApi, [
                'headers' => [
                    'x-api-key' => $this->chaveApi,
                    'anthropic-version' => $this->versaoApi,
                    'content-type' => 'application/json',
                ],
                'json' => $payload,
            ]);

            $body = json_decode($response->getBody()->getContents(), true);

            return $body['content'][0]['text'] ?? null;
        } catch (GuzzleException $e) {
            Log::error('IaClaude: falha ao chamar a API da Claude', [
                'erro' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
