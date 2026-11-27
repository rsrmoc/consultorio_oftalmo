<?php

namespace App\Http\Controllers\rpclinica;

use App\Http\Controllers\Controller;
use App\Model\rpclinica\ChatMensagem;
use App\Model\rpclinica\Usuario;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Retorna a lista de usuários ativos (exceto o próprio) com:
     * - Quantidade de mensagens não lidas
     * - Status online (last_seen_at nos últimos 3 minutos)
     * - Última mensagem trocada
     */
    public function usuarios(Request $request)
    {
        $eu = Auth::guard('rpclinica')->user();
        $onlineThreshold = Carbon::now()->subMinutes(3);

        $usuarios = Usuario::where('cd_usuario', '!=', $eu->cd_usuario)
            ->where('sn_ativo', 'S')
            ->orderBy('nm_usuario')
            ->get(['cd_usuario', 'nm_usuario', 'admin', 'last_seen_at']);

        $resultado = $usuarios->map(function ($usuario) use ($eu, $onlineThreshold) {
            // Mensagens não lidas enviadas por este usuário para mim
            $naoLidas = ChatMensagem::where('cd_remetente', $usuario->cd_usuario)
                ->where('cd_destinatario', $eu->cd_usuario)
                ->where('lida', false)
                ->count();

            // Última mensagem entre os dois
            $ultima = ChatMensagem::where(function ($q) use ($eu, $usuario) {
                    $q->where('cd_remetente', $eu->cd_usuario)
                      ->where('cd_destinatario', $usuario->cd_usuario);
                })->orWhere(function ($q) use ($eu, $usuario) {
                    $q->where('cd_remetente', $usuario->cd_usuario)
                      ->where('cd_destinatario', $eu->cd_usuario);
                })
                ->orderByDesc('created_at')
                ->first(['mensagem', 'created_at', 'cd_remetente']);

            $online = $usuario->last_seen_at && Carbon::parse($usuario->last_seen_at)->gte($onlineThreshold);

            return [
                'cd_usuario'   => $usuario->cd_usuario,
                'nm_usuario'   => $usuario->nm_usuario,
                'admin'        => $usuario->admin,
                'online'       => $online,
                'nao_lidas'    => $naoLidas,
                'ultima_msg'   => $ultima ? [
                    'texto'       => mb_strimwidth($ultima->mensagem, 0, 50, '...'),
                    'data'        => $ultima->created_at->format('d/m H:i'),
                    'de_mim'      => (string)$ultima->cd_remetente === (string)$eu->cd_usuario,
                    'data_raw'    => $ultima->created_at->toISOString(),
                ] : null,
            ];
        });

        // Ordena: com mensagens não lidas primeiro, depois online, depois nome
        $resultado = $resultado->sortByDesc(function ($u) {
            return [$u['nao_lidas'] > 0 ? 1 : 0, $u['online'] ? 1 : 0];
        })->values();

        return response()->json($resultado);
    }

    /**
     * Retorna as mensagens da conversa entre o usuário logado e o destinatário.
     * Aceita parâmetro ?desde=ID para buscar apenas mensagens novas (polling).
     * Também marca as mensagens recebidas como lidas.
     */
    public function mensagens(Request $request, $cdDestinatario)
    {
        $eu = Auth::guard('rpclinica')->user();
        $desde = $request->query('desde'); // ID da última mensagem já carregada

        $query = ChatMensagem::where(function ($q) use ($eu, $cdDestinatario) {
                $q->where('cd_remetente', $eu->cd_usuario)
                  ->where('cd_destinatario', $cdDestinatario);
            })->orWhere(function ($q) use ($eu, $cdDestinatario) {
                $q->where('cd_remetente', $cdDestinatario)
                  ->where('cd_destinatario', $eu->cd_usuario);
            });

        if ($desde) {
            $mensagens = $query->where('id', '>', (int) $desde)
                               ->orderBy('id')
                               ->get([
                                   'id', 'cd_remetente', 'mensagem', 'lida', 'created_at'
                               ]);
        } else {
            // Primeira carga: últimas 50 mensagens
            $mensagens = $query->orderByDesc('id')
                               ->limit(50)
                               ->get([
                                   'id', 'cd_remetente', 'mensagem', 'lida', 'created_at'
                               ])
                               ->reverse()
                               ->values();
        }

        // Marca como lidas as mensagens recebidas
        ChatMensagem::where('cd_remetente', $cdDestinatario)
            ->where('cd_destinatario', $eu->cd_usuario)
            ->where('lida', false)
            ->update(['lida' => true]);

        return response()->json($mensagens->map(function ($m) use ($eu) {
            return [
                'id'         => $m->id,
                'de_mim'     => (string)$m->cd_remetente === (string)$eu->cd_usuario,
                'mensagem'   => $m->mensagem,
                'data'       => $m->created_at->format('d/m H:i'),
            ];
        }));
    }

    /**
     * Envia uma nova mensagem.
     */
    public function enviar(Request $request)
    {
        $eu = Auth::guard('rpclinica')->user();

        $request->validate([
            'cd_destinatario' => 'required|exists:usuarios,cd_usuario',
            'mensagem'        => 'required|string|max:2000',
        ]);

        $msg = ChatMensagem::create([
            'cd_remetente'    => $eu->cd_usuario,
            'cd_destinatario' => $request->cd_destinatario,
            'mensagem'        => $request->mensagem,
            'lida'            => false,
        ]);

        // 1. Total de mensagens não lidas que o destinatário tem especificamente vindas de MIM
        $naoLidasDesteRemetente = ChatMensagem::where('cd_remetente', $eu->cd_usuario)
            ->where('cd_destinatario', $request->cd_destinatario)
            ->where('lida', false)
            ->count();

        // 2. Total global de mensagens não lidas que o destinatário tem (todos os usuários)
        $naoLidasGlobal = ChatMensagem::where('cd_destinatario', $request->cd_destinatario)
            ->where('lida', false)
            ->count();

        // 3. Disparar evento via Pusher manualmente (para evitar problemas de compatibilidade do Laravel 7 com Pusher SDK v7)
        try {
            $options = config('broadcasting.connections.pusher.options', []);
            if (!isset($options['host'])) $options['host'] = '127.0.0.1';
            if (!isset($options['port'])) $options['port'] = 6001;
            if (!isset($options['scheme'])) $options['scheme'] = 'http';
            if (!isset($options['encrypted'])) $options['encrypted'] = false;
            if (!isset($options['useTLS'])) $options['useTLS'] = false;

            $pusher = new \Pusher\Pusher(
                config('broadcasting.connections.pusher.key') ?: 'rpclinic-key',
                config('broadcasting.connections.pusher.secret') ?: 'rpclinic-secret',
                config('broadcasting.connections.pusher.app_id') ?: 'rpclinic',
                $options
            );

            $pusher->trigger(
                'private-chat.' . $request->cd_destinatario,
                'nova-mensagem',
                [
                    'id'              => $msg->id,
                    'mensagem'        => $msg->mensagem,
                    'data'            => $msg->created_at->format('d/m H:i'),
                    'data_raw'        => $msg->created_at->toISOString(),
                    'cd_remetente'    => $eu->cd_usuario,
                    'nao_lidas'       => $naoLidasDesteRemetente,
                    'nao_lidas_total' => $naoLidasGlobal
                ]
            );
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Erro ao disparar evento Pusher: " . $e->getMessage());
        }

        return response()->json([
            'id'       => $msg->id,
            'de_mim'   => true,
            'mensagem' => $msg->mensagem,
            'data'     => $msg->created_at->format('d/m H:i'),
        ]);
    }

    /**
     * Heartbeat: atualiza o last_seen_at do usuário.
     * Chamado periodicamente pelo front-end para indicar que está online.
     */
    public function heartbeat(Request $request)
    {
        Auth::guard('rpclinica')->user()->update(['last_seen_at' => Carbon::now()]);
        return response()->json(['ok' => true]);
    }

    /**
     * Conta total de mensagens não lidas (para badge no ícone do chat).
     * Só retorna o total de não lidas para o usuário logado.
     */
    public function naoLidas(Request $request)
    {
        $eu = Auth::guard('rpclinica')->user();
        $total = ChatMensagem::where('cd_destinatario', $eu->cd_usuario)
            ->where('lida', false)
            ->count();

        return response()->json(['total' => $total]);
    }

    /**
     * Autorização manual para o WebSocket (Pusher).
     */
    public function auth(Request $request)
    {
        try {
            \Illuminate\Support\Facades\Auth::shouldUse('rpclinica');
            $user = $request->user();

            if (!$user) {
                return response()->json(['error' => 'Unauthenticated'], 403);
            }

            $channelName = $request->channel_name;
            $socketId = $request->socket_id;

            if (!$channelName || !$socketId) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            // 1. Validar autorização do canal
            $authorized = false;
            $presenceData = null;

            if (Str::startsWith($channelName, 'private-chat.')) {
                $userId = Str::replaceFirst('private-chat.', '', $channelName);
                if ((string)$user->cd_usuario === (string)$userId) {
                    $authorized = true;
                }
            } elseif ($channelName === 'presence-chat') {
                $authorized = true;
                $presenceData = [
                    'user_id' => (string)$user->cd_usuario,
                    'user_info' => [
                        'name' => $user->nm_usuario
                    ]
                ];
            }

            if (!$authorized) {
                return response()->json(['error' => 'Forbidden'], 403);
            }

            // 2. Obter configurações com fallbacks explícitos
            $key = config('broadcasting.connections.pusher.key') ?: 'rpclinic-key';
            $secret = config('broadcasting.connections.pusher.secret') ?: 'rpclinic-secret';
            $app_id = config('broadcasting.connections.pusher.app_id') ?: 'rpclinic';

            $options = config('broadcasting.connections.pusher.options', []);
            if (!isset($options['host'])) $options['host'] = '127.0.0.1';
            if (!isset($options['port'])) $options['port'] = 6001;
            if (!isset($options['scheme'])) $options['scheme'] = 'http';
            if (!isset($options['encrypted'])) $options['encrypted'] = false;
            if (!isset($options['useTLS'])) $options['useTLS'] = false;

            $pusher = new \Pusher\Pusher($key, $secret, $app_id, $options);

            // 3. Gerar a assinatura
            if (Str::startsWith($channelName, 'presence-')) {
                $auth = $pusher->presence_auth($channelName, $socketId, $presenceData['user_id'], $presenceData['user_info']);
            } else {
                $auth = $pusher->socket_auth($channelName, $socketId);
            }

            // 4. Limpar qualquer buffer de saída para evitar JSON inválido
            if (ob_get_length()) ob_clean();

            return response($auth)->header('Content-Type', 'application/json');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Chat Auth Erro: " . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
