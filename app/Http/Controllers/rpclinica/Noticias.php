<?php


namespace App\Http\Controllers\rpclinica;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\rpclinica\Empresa;
use Exception;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;

class Noticias extends Controller
{
    public function index(Request $request)
    {
        $empresa =  Empresa::find($request->user()->cd_empresa);
        $local = $empresa->link_noticias ?? 'Montes Claros';
        // Paginação
        $page = $request->get('page', 1);
        $perPage = 6; // 6 notícias por página (3 linhas de 2 colunas)
 
        try {
            $apiKey = 'af8955037397559c85807d5569b64466';
            $endpoint = 'search';
            
            // Calcula quantas notícias buscar (considerando possíveis duplicatas)
            $maxResults = $perPage * 2; // Busca o dobro para garantir itens suficientes
            
            // Parâmetros da requisição
            $parameters = http_build_query([
                'q' => $local,
                'lang' => 'pt',
                'max' => $maxResults,
                'apikey' => $apiKey
            ]);
            
            $url = "https://gnews.io/api/v4/{$endpoint}?{$parameters}";
            
            // Inicializa cURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            
            // Executa a requisição
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            // Verifica se houve erro
            if ($error) {
                \Log::error('GNews cURL Error: ' . $error);
                $allNoticias = [];
            } elseif ($httpCode == 200) {
                $data = json_decode($response, true);
                $articles = $data['articles'] ?? [];
                
                // Remove notícias duplicadas baseado na URL
                $uniqueUrls = [];
                $allNoticias = [];
                
                foreach ($articles as $article) {
                    $url = $article['url'] ?? '';
                    if (!in_array($url, $uniqueUrls) && !empty($url)) {
                        $uniqueUrls[] = $url;
                        $allNoticias[] = $article;
                    }
                }
            } else {
                \Log::error('GNews API Error: HTTP ' . $httpCode . ' - ' . $response);
                $allNoticias = [];
            }
            
            // Implementa paginação manual
            $total = count($allNoticias);
            $lastPage = ceil($total / $perPage);
            $offset = ($page - 1) * $perPage;
            
            $noticias = array_slice($allNoticias, $offset, $perPage);
            
            $pagination = [
                'current_page' => $page,
                'last_page' => $lastPage,
                'per_page' => $perPage,
                'total' => $total,
                'from' => $offset + 1,
                'to' => min($offset + $perPage, $total)
            ];
            
        } catch (Exception $e) {
            $noticias = [];
            $pagination = [
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => $perPage,
                'total' => 0,
                'from' => 0,
                'to' => 0
            ];
            \Log::error('GNews Exception: ' . $e->getMessage());
        } 
   
        return view('rpclinica.noticias.lista', compact('noticias', 'pagination'));
    }
  
}
