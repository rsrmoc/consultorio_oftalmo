<!DOCTYPE html>
<html>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RPclinic</title>

    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta charset="UTF-8">
    <meta http-equiv="Pragma" content="no-cache">
    <meta name="Cache-Control" content="no-cache">
    <meta name="Cache-Control" content="max-age=0,must-revalidate">
    <meta http-equiv="Expires" content="-1">

    <meta name="description" content="RPclinic" />
    <meta name="keywords" content="RPclinic" />
    <meta name="author" content="RPsys" />
    <link rel="icon" href='{{ asset('assets/images/favicon.svg') }}' type="image/x-icon" />
    <!-- Styles -->
    <link href='{{ asset('assets/fonts/css.css?family=Open+Sans:400,300,600') }}' rel='stylesheet' type='text/css'>

    <link href='{{ asset('assets/plugins/pace-master/themes/blue/pace-theme-flash.css') }}' rel="stylesheet" />
    <link href='{{ asset('assets/plugins/uniform/css/uniform.default.min.css') }}' rel="stylesheet" />
    <link href='{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}' rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/plugins/fontawesome/css/font-awesome.css') }}' rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/plugins/line-icons/simple-line-icons.css') }}' rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/plugins/offcanvasmenueffects/css/menu_cornerbox.css') }}' rel="stylesheet"
        type="text/css" />
    <link href='{{ asset('assets/plugins/waves/waves.min.css') }}' rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/plugins/switchery/switchery.min.css') }}' rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/plugins/3d-bold-navigation/css/style.css') }}' rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/plugins/summernote-master/summernote.css') }}' rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/plugins/bootstrap-datepicker/css/datepicker3.css') }}' rel="stylesheet"
        type="text/css" />
    <link href='{{ asset('assets/plugins/bootstrap-colorpicker/css/colorpicker.css') }}' rel="stylesheet"
        type="text/css" />
    <link href='{{ asset('assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}' rel="stylesheet"
        type="text/css" />
    <link href='{{ asset('assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css') }}' rel="stylesheet"
        type="text/css" />

    <!-- Theme Styles -->
    <link href='{{ asset('assets/css/modern.min.css') }}' rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/css/themes/green.css') }}' class="theme-color" rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/css/custom.css') }}' rel="stylesheet" type="text/css" />


    <script src='{{ asset('assets/plugins/3d-bold-navigation/js/modernizr.js') }}'></script>
    <script src='{{ asset('assets/plugins/offcanvasmenueffects/js/snap.svg-min.js') }}'></script>

    <link href='{{ asset('assets/plugins/slidepushmenus/css/component.css') }}' rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/plugins/select2/css/select2.min.css') }}' rel="stylesheet" type="text/css" />

    <!-- Jquery -->
    <script src='{{ asset('assets/plugins/jquery/jquery-2.1.4.min.js') }}'></script>
    <script src='{{ asset('assets/plugins/jquery-ui/jquery-ui.min.js') }}'></script>
    <script src='{{ asset('assets/plugins/3d-bold-navigation/js/modernizr.js') }}'></script>
    <script src='{{ asset('assets/plugins/offcanvasmenueffects/js/snap.svg-min.js') }}'></script>

    <script src='{{ asset('assets/plugins/sweetalert2/sweetalert2.all.min.js') }}'></script>
    <script src='{{ asset('assets/plugins/toastr/toastr.min.js') }}'></script>
    <link rel="stylesheet" type="text/css" href='{{ asset('assets/plugins/toastr/toastr.min.css') }}'>

    <script src='{{ asset('assets/plugins/dropzone/dropzone.min.js') }}'></script>
    <link rel="stylesheet" type="text/css" href='{{ asset('assets/plugins/dropzone/dropzone.min.css') }}'>

    <script src='{{ asset('assets/plugins/ckeditor/ckeditor.js') }}'></script>

    <link href='{{ asset('assets/plugins/jstree/themes/default/style.min.css') }}' rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href='{{ asset('css/app.css') }}'>

    <!--<link rel="stylesheet" href='{{ asset('css/simple-calendar.css') }}'> -->

    <link href='{{ asset('assets/plugins/fullcalendar/fullcalendar.min.css') }}' rel="stylesheet" type="text/css" />
    <link href='{{ asset('assets/plugins/fullcalendar/fullcalendar.print.css') }}' rel='stylesheet' media='print' />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/pusher-js@7.6.0/dist/web/pusher.min.js"></script>
    <script>
        window._chatUserId = "{{ auth()->guard('rpclinica')->user() ? auth()->guard('rpclinica')->user()->cd_usuario : 0 }}";

        function _getPusherClient() {
            if (window._pusherClient) return window._pusherClient;


            const pusherKey = "{{ env('PUSHER_APP_KEY') }}" || "rpclinic-key";


            if (typeof Pusher === 'undefined') {
                console.error("Pusher não encontrado!");
                return null;
            }
            if (!window._chatUserId || window._chatUserId === "0") {
                console.warn("Usuário não identificado.");
                return null;
            }

            const isHttps = window.location.protocol === 'https:';

            Pusher.logToConsole = true; // Ativa os logs do WebSocket no console do navegador

            window._pusherClient = new Pusher(pusherKey, {
                wsHost: window.location.hostname === 'localhost' ? '127.0.0.1' : window.location.hostname,
                wsPort: 6001,
                forceTLS: false,
                disableStats: true,
                enabledTransports: ['ws'],
                cluster: '{{ config("broadcasting.connections.pusher.options.cluster", "mt1") }}',
                authEndpoint: "{{ route('chat.auth') }}",
                auth: {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            });

            window._pusherClient.connection.bind('state_change', (states) => {

            });

            window._pusherClient.connection.bind('error', (err) => {
                console.error("Pusher Connection Error:", JSON.stringify(err));
            });

            return window._pusherClient;
        }
    </script>
    @yield('scriptsHeader')

</head>

<!-- <body class="page-header-fixed @if (Session::has('menuCompact')) {{ Session::get('menuCompact') }} @endif"> -->

<body class="page-header-fixed page-header-fixed small-sidebar ">

    <div class="overlay"></div>

    {{-- CHAT PANEL: Lista de Usuários --}}
    <nav class="cbp-spmenu cbp-spmenu-vertical cbp-spmenu-right" id="cbp-spmenu-s1" x-data="chatApp()" x-init="init()">
        <h3>
            <span class="pull-left">Chat Interno</span>
            <a href="javascript:void(0);" class="pull-right" id="closeRight"><i class="fa fa-times"></i></a>
        </h3>
        <div class="chat-users-list" style="padding:5px 0;">
            <template x-if="usuarios.length === 0">
                <div style="padding:15px;color:#aaa;text-align:center;font-size:13px;">Carregando usuários...</div>
            </template>
            <template x-for="u in usuarios" :key="u.cd_usuario">
                <a href="javascript:void(0);" class="showRight2"
                    style="position:relative;padding:10px 12px;display:flex;align-items:center;gap:10px;border-bottom:1px solid rgba(255,255,255,0.07);"
                    @click="abrirConversa(u)">

                    {{-- Avatar com bolinha de online --}}
                    <div style="position:relative;flex-shrink:0;">
                        <div style="width:38px;height:38px;border-radius:50%;background:#22BAA0;display:flex;align-items:center;justify-content:center;font-weight:bold;color:#fff;font-size:14px;text-transform:uppercase;"
                            x-text="u.nm_usuario.charAt(0)"></div>
                        <span x-show="u.online"
                            style="position:absolute;bottom:1px;right:1px;width:9px;height:9px;background:#4caf50;border-radius:50%;border:2px solid #3a3a4a;"></span>
                    </div>

                    {{-- Nome e última mensagem --}}
                    <span style="flex:1;overflow:hidden;">
                        <span x-text="u.nm_usuario"
                            style="display:block;font-size:13px;font-weight:600;color:#ddd;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></span>
                        <small x-show="u.ultima_msg"
                            x-text="u.ultima_msg ? (u.ultima_msg.de_mim ? 'Você: ' : '') + u.ultima_msg.texto : ''"
                            style="color:#aaa;font-size:11px;white-space:nowrap;overflow:hidden;display:block;text-overflow:ellipsis;"></small>
                    </span>

                    {{-- Badge de não lidas --}}
                    <span x-show="u.nao_lidas > 0" x-text="u.nao_lidas"
                        style="background:#e53935;color:#fff;border-radius:10px;padding:1px 6px;font-size:11px;font-weight:bold;flex-shrink:0;"></span>

                    {{-- Horário última msg --}}
                    <small x-show="u.ultima_msg" x-text="u.ultima_msg ? u.ultima_msg.data : ''"
                        style="color:#888;font-size:10px;flex-shrink:0;"></small>
                </a>
            </template>
        </div>
    </nav>

    {{-- CHAT PANEL: Conversa --}}
    <nav class="cbp-spmenu cbp-spmenu-vertical cbp-spmenu-right" id="cbp-spmenu-s2" x-data="chatConversa()"
        x-init="init()">
        <h3>
            <span class="pull-left" x-text="nomeContato || 'Conversa'" style="max-width:calc(100% - 30px);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:inline-block;vertical-align:middle;"></span>
            <a href="javascript:void(0);" class="pull-right" id="closeRight2" ><i class="fa fa-angle-right"></i></a>
        </h3>
        <div id="chat-messages-area" class="chat"
             style="flex:1;overflow-y:auto;padding:10px;min-height:0;overscroll-behavior:contain;">
            <template x-for="m in mensagens" :key="m.id">
                <div :class="m.de_mim ? 'chat-item chat-item-right' : 'chat-item chat-item-left'"
                     style="display:flex; padding:6px 10px; width:100%; box-sizing:border-box;"
                     :style="m.de_mim ? 'justify-content:flex-end;' : 'justify-content:flex-start;'">

                    <div style="display:flex; max-width:85%; gap:8px;" :style="m.de_mim ? 'flex-direction:row-reverse;' : ''">

                        {{-- Avatar (apenas se não for de mim) --}}
                        <div x-show="!m.de_mim" style="flex-shrink:0;">
                            <div style="width:30px;height:30px;border-radius:50%;background:#22BAA0;display:flex;align-items:center;justify-content:center;font-weight:bold;color:#fff;font-size:12px;text-transform:uppercase;"
                                x-text="inicialContato"></div>
                        </div>

                        {{-- Bolha de mensagem (estilo WhatsApp) --}}
                        <div class="chat-message" style="padding:6px 10px 4px; border-radius:12px; min-width:80px; max-width:100%; word-wrap:break-word; margin:0; float:none; box-shadow:0 1px 2px rgba(0,0,0,0.1);">
                            <span x-text="m.mensagem" style="line-height:1.4; display:block; font-size:13px;"></span>
                            <div style="display:flex;justify-content:flex-end;margin-top:2px;">
                                <span x-text="m.data" :style="m.de_mim ? 'color:rgba(255,255,255,0.75);' : 'color:rgba(0,0,0,0.45);'" style="font-size:10px;white-space:nowrap;line-height:1;"></span>
                            </div>
                        </div>

                    </div>

                </div>
            </template>
            <div x-show="mensagens.length===0" style="color:#aaa;text-align:center;font-size:13px;padding:20px;">Nenhuma mensagem ainda.</div>
        </div>
        <div class="chat-write" style="flex-shrink:0;">
            <form class="form-horizontal" @submit.prevent="enviar()">
                <div class="input-group">
                    <input type="text" class="form-control"
                           id="chat-input-text"
                           placeholder="Digite sua mensagem"
                           autocomplete="off"
                           @keydown.enter.prevent="enviar()">
                    <span class="input-group-btn">
                        <button type="submit" class="btn btn-primary" :disabled="enviando">Enviar</button>
                    </span>
                </div>
            </form>
        </div>
    </nav>

    <div id="rpclinica-loader">
        <img src='{{ asset('assets\images\logo_loader.svg') }}' style="width: 130px;  ">
        <div id="rpclinica-loader-loader"></div>
    </div>


    <form class="search-form" action="#" method="GET">

        <div class="input-group">
            <div class="row">
                <div class="col-lg-2  col-md-3 col-xs-5">
                    <input type="date" name="search" class="form-control search-input" placeholder="Search...">
                </div>

            </div>


            <span class="input-group-btn">
                <button class="btn btn-default close-search waves-effect waves-button waves-classic" type="button">
                    <i class="fa fa-check"></i>
                </button>
            </span>


        </div><!-- Input Group -->

    </form><!-- Search Form -->


    <div class="overlay"></div>
    <main class="page-content content-wrap">

        <!-- header-->
        @include('rpclinica.layout.header')
        <!-- header-->

        <!-- sidebar-->
        @include('rpclinica.layout.menu')
        <!-- sidebar-->

        <div class="page-inner">

            <!-- conteudo da pagina -->
            @yield('content')
            <!-- conteudo da pagina -->

            <div class="page-footer">
                <p class="no-s">2022 &copy; RPclinic</p>
            </div>

        </div>

    </main>

    <!-- footer-->
    @include('rpclinica.layout.footer')
    <!-- footer-->

    <script src='{{ asset('js/app.js') }}'></script>
    <script language="javascript">
        function moeda(a, e, r, t) {
            let n = "",
                h = j = 0,
                u = tamanho2 = 0,
                l = ajd2 = "",
                o = window.Event ? t.which : t.keyCode;
            if (13 == o || 8 == o)
                return !0;
            if (n = String.fromCharCode(o), -1 == "0123456789".indexOf(n))
                return !1;
            for (u = a.value.length, h = 0; h < u && ("0" == a.value.charAt(h) || a.value.charAt(h) == r); h++)
                ;
            for (l = ""; h < u; h++)
                -
                    1 != "0123456789".indexOf(a.value.charAt(h)) && (l += a.value.charAt(h));
            if (l += n, 0 == (u = l.length) && (a.value = ""), 1 == u && (a.value = "0" + r + "0" + l), 2 == u && (a.value =
                "0" + r + l), u > 2) {
                for (ajd2 = "", j = 0, h = u - 3; h >= 0; h--)
                    3 == j && (ajd2 += e, j = 0), ajd2 += l.charAt(h), j++;
                for (a.value = "", tamanho2 = ajd2.length, h = tamanho2 - 1; h >= 0; h--)
                    a.value += ajd2.charAt(h);
                a.value += r + l.substr(u - 2, u)
            }
            return !1
        }
    </script>
    {{-- Alpine.js CDN (Removido pois já está no app.js) --}}

    <script>
        // ============================================================
        // chatApp: painel lateral de usuários
        // ============================================================
        function chatApp() {
            return {
                usuarios: [],
                totalNaoLidas: 0,
                _heartbeatTimer: null,
                _wsOk: false,
                _pollingFallbackTimer: null,

                init() {
                    this.carregarUsuarios();
                },

                async carregarUsuarios() {
                    try {
                        const res = await axios.get('/rpclinica/json/chat/usuarios');
                        this.usuarios = res.data;
                    } catch(e) {}
                },

                async atualizarNaoLidas() {
                    try {
                        const res = await axios.get('/rpclinica/json/chat/nao-lidas');
                        this.totalNaoLidas = res.data.total;
                        // Atualiza badge no ícone do header
                        const badge = document.getElementById('chat-badge');
                        if (badge) {
                            badge.textContent = this.totalNaoLidas > 0 ? this.totalNaoLidas : '';
                            badge.style.display = this.totalNaoLidas > 0 ? 'inline-block' : 'none';
                        }
                    } catch(e) {}
                },

                async heartbeat() {
                    try { await axios.post('/rpclinica/json/chat/heartbeat'); } catch(e) {}
                },

                abrirConversa(usuario) {
                    // Emite evento para o painel de conversa
                    window.dispatchEvent(new CustomEvent('chat:abrirConversa', { detail: usuario }));
                    // Abre painel da conversa
                    if (typeof showPanel === 'function') showPanel();
                    else {
                        document.getElementById('cbp-spmenu-s2').classList.add('cbp-spmenu-open');
                        document.getElementById('cbp-spmenu-s1').classList.remove('cbp-spmenu-open');
                    }
                }
            };
        }

        // ============================================================
        // chatConversa: painel de mensagens (WebSocket via Pusher)
        // ============================================================
        function chatConversa() {
            return {
                mensagens: [],
                texto: '',
                enviando: false,
                nomeContato: '',
                inicialContato: '',
                cdDestinatario: null,
                ultimoId: 0,
                _pusherChannel: null,
                _pollingTimer: null,

                init() {
                },



            };
        }
    </script>

    @yield('scripts')

    <script>
        $(document).ready(function () {
            // Remove o handler legado do modern.min.js que chama slimscroll a cada tecla,
            // resetando o scroll do chat. A navegação do chat agora é gerenciada pelo Alpine.js.
            $('.chat-write form input').off('keypress');
        });
    </script>

    @if (session()->has('success'))
        <script>
            toastr["success"]('{{ session('success') }}');
        </script>
    @endif
    @if (session()->has('error'))
        <script>
            toastr["error"]('{{ session('error') }}');
        </script>
    @endif
</body>

</html>
