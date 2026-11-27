<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Canal privado por usuário para mensagens de chat em tempo real
Broadcast::channel('private-chat.{userId}', function ($user, $userId) {
    return (string) $user->cd_usuario === (string) $userId;
});
// Canal de presença para detecção de usuários online/offline em tempo real
Broadcast::channel('presence-chat', function ($user) {
    if ($user) {
        return ['id' => (string) $user->cd_usuario, 'name' => $user->nm_usuario];
    }
});
