<?php

namespace App\Bibliotecas;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class ClaudeService
{
    private string $apiKey;
    private string $apiUrl;
    private string $version;

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.key');
        $this->apiUrl = config('services.anthropic.url');
        $this->version = config('services.anthropic.version');
    }

    public function generateText(string $prompt, string $model = 'claude-3-5-sonnet-20241022', int $maxTokens = 1024): string
    {
        try {
            $response = Http::withHeaders([
                'x-api-key' => $this->apiKey,
                'anthropic-version' => $this->version,
                'content-type' => 'application/json',
            ])->post($this->apiUrl, [
                'model' => $model,
                'max_tokens' => $maxTokens,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
            ]);

            if ($response->successful()) {
                return $response->json('content.0.text') ?? '';
            }

            throw new \Exception('Erro na API do Claude: ' . $response->body());
        } catch (\Exception $e) {
            logger()->error('Falha ao conectar com Claude: ' . $e->getMessage());
            return 'Desculpe, ocorreu um erro ao processar sua requisição.' . $e->getMessage();
        }
    }
}
