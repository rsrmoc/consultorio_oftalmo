<div class="navbar">

    <script type="text/javascript">

        @if($mensagem = session('mensagem'))
            @if ($mensagem['icon'] == 'success')
                toastr.success("{{ $mensagem['text'] ?? '' }}","{{ $mensagem['title'] ?? '' }}");
            @endif

            @if ($mensagem['icon'] == 'error')
                toastr.error("{{ $mensagem['text'] ?? '' }}","{{ $mensagem['title'] ?? $mensagem }}");
            @endif

            @if ($mensagem['icon'] == 'warning')
                toastr.warning("{{ $mensagem['text'] ?? '' }}","{{ $mensagem['title'] ?? $mensagem }}");
            @endif

            @if ($mensagem['icon'] == 'info')
                toastr.info("{{ $mensagem['text'] ?? '' }}","{{ $mensagem['title'] ?? $mensagem }}");
            @endif
        @endif

        function RPclinicMenu(){
            axios.get('/rpclinica/menu');
        }

    </script>

    <div class="navbar-inner">
        <div class="sidebar-pusher">
            <a href="javascript:void(0);" class="waves-effect waves-button waves-classic push-sidebar">
                <i class="fa fa-bars"></i>
            </a>
        </div>
        <div class="logo-box" style="width: auto;" >
            <a href="#" class="logo-text"><img src="{{ asset('assets\images\logo_menu.svg') }}" style="width: 155px;  "></a>
        </div><!-- Logo Box -->



        <div class="topmenu-outer">
            <div class="top-menu">
                <ul class="nav navbar-nav navbar-left">
                    <li>
                        <a href="javascript:void(0);" onclick="RPclinicMenu();" class="waves-effect waves-button waves-classic sidebar-toggle"><i class="fa fa-bars"></i></a>
                    </li>

                    @yield('filterHeader')

                    <li class="resumo-paciente">
                        <a href="javascript:void(0);" style= " padding: 5px; padding-left: 0px;">
                            @yield('resumoPaciente')
                        </a>
                    </li>


                </ul>

                <ul class="nav navbar-nav navbar-right">

                    <li class="dropdown">
                        <a href="{{ route('tutorial') }}" class="dropdown-toggle waves-effect waves-button waves-classic"  >
                            <span class="user-name"><span class="glyphicon glyphicon-facetime-video" aria-hidden="true" style="margin-right: 4px;"></span> Tutoriais</span>
                        </a>
                    </li>

                    <li class="dropdown">
                        <a href="{{ route('noticias') }}" class="dropdown-toggle waves-effect waves-button waves-classic"  >
                            <span class="user-name"><span class="glyphicon glyphicon-bullhorn" aria-hidden="true" style="margin-right: 4px;"></span> Notícias</span>
                        </a>
                    </li>

                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle waves-effect waves-button waves-classic" data-toggle="dropdown">
                            @php
                                $User= explode(' ',request()->user()->nm_usuario);
                            @endphp
                            <span class="user-name">{{ ucfirst(strtolower($User[0])) }} <i class="fa fa-angle-down"></i></span>

                            <img class="img-circle avatar" src="{{ asset('assets/images/user.png') }}" width="40" height="40" alt="">


                        </a>
                        <ul class="dropdown-menu dropdown-list" role="menu">

                            @if (in_array('usuario.listar', Session::get('perfil')) || auth()->guard('rpclinica')->user()->admin == 'S')
                                <li role="presentation"><a href="{{ route('usuario.listar') }}"><i class="fa fa-user"></i>Criação de Usuários</a></li>
                            @endif

                            @if (in_array('usuario.listar', Session::get('perfil')) || auth()->guard('rpclinica')->user()->admin == 'S')
                            <li role="presentation"><a href="{{ route('perfil.listar') }}"><i class="fa fa-book"></i>Perfil de Acesso</a></li>
                            @endif

                            @if (in_array('relatorios.list', Session::get('perfil')) || auth()->guard('rpclinica')->user()->admin == 'S')
                                <li role="presentation"><a href="{{ route('relatorios.list') }}"><i class="fa fa-th-list"></i>Report Designer</a></li>
                            @endif
                            @if (in_array(['usuario.listar','relatorios.list','usuario.listar'], Session::get('perfil')) || auth()->guard('rpclinica')->user()->admin == 'S')
                                <li role="presentation" class="divider"></li>
                            @endif
                            <li role="presentation"><a href="{{ route('rpclinica.usuario.alterar') }}"><i class="fa fa-unlock-alt"></i>Alteração de Senha</a></li>

                            <li role="presentation"><a href="{{ route('rpclinica.logout') }}"><i class="fa fa-sign-out m-r-xs"></i>Sair</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('rpclinica.logout') }}" class="log-out waves-effect waves-button waves-classic">
                            <span><i class="fa fa-sign-out m-r-xs"></i>Sair</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" class="waves-effect waves-button waves-classic" id="showRight" style="position:relative;">
                            <i class="fa fa-comments"></i>
                            <span id="chat-badge"
                                  style="display:none;position:absolute;top:6px;right:6px;min-width:16px;height:16px;background:#e53935;color:#fff;border-radius:8px;font-size:10px;font-weight:bold;text-align:center;line-height:16px;padding:0 3px;"></span>
                        </a>
                    </li>
                </ul><!-- Nav -->
            </div><!-- Top Menu -->
        </div>
    </div>
</div><!-- Navbar -->
<style>
    input::file-selector-button {
        font-weight: normal;
        color: #fff;
        background-color: #22BAA0;
        border-color: transparent;
     }
    .center{ text-align: center; }
    .right{ text-align: right; }
    .left{ text-align: left; }
    .red{ color: red; }
    .error{ color: red; }
    .label-aguardando {
        background: #FF9800;
    }
    ul>.active{
          border-top: 3px solid #8CDDCD;
    }
    ul>.active>a>i{
        color: #8CDDCD;
        margin-right: 10px;
        font-size: 15px;
    }
    ul>.active>a>span{
        color: #8CDDCD;
        margin-right: 10px;
        font-size: 15px;
    }
    .fa{
        margin-right: 7px;
    }
    .bold { font-weight: bold;}

    .upper{ text-transform: uppercase; }

    .btn .fa{
        margin-right: 0px;
    }
    .m-b-xs{
        margin-bottom: 0px;
    }

    /* Calendario EVENTO*/


    .event-bg {
            color: #7A6600;
            background-color: #F9F1C8;
            border-color: #E6A21A;
        }

        .event-am {
            color: #7A6600;
            background-color: #FFFCEB;
            border-color: #FFD500;
        }

        .event-ac {
            color: #00627A;
            background-color: #EFF8FB;
            border-color: #00CCFF;
        }

        .event-ae {
            color: #00417A;
            background-color: #C2E2FF;
            border-color: #008CFF;
        }

        .event-lc {
            color: #803C00;
            background-color: #FFF1E5;
            border-color: #FF7700;
        }

        .event-le {
            color: #7A2100;
            background-color: #FFD2C2;
            border-color: #FF4400;

        }

        .event-ll {
            color: #41007A;
            background-color: #F5EBFF;
            border-color: #8800FF;
        }

        .event-rx {
            color: #00107A;
            background-color: #C2CAFF;
            border-color: #0022FF;
        }

        .event-vc {
            color: #226218;
            background-color: #F0FBEF;
            border-color: #40BF4A;
        }

        .event-ve {
            color: #226218;
            background-color: #CAFFC2;
            border-color: #00800B;
}
        }

        .event-rs {
            color: #7A0062;
            background-color: #FFEBFB;
            border-color: #FF00CC;
        }

        .event-vm {
            color: #7A0018;
            background-color: #FFC2CE;
            border-color: #FF0033;
        }
        .event-livre {
            color: #353333;
            background-color: #d6e1df;
            border-color: #8f8c8c;
        }
        .swal2-popup{
            border-radius: 0px;
        }
        .swal-button{
            margin: 2px;
        }

        .swal2-styled.swal2-confirm{
                border-radius: 0;
                font-size: 1.1em;
        }
        .swal2-styled.swal2-cancel{
                border-radius: 0;
                font-size: 1.1em;
        }
        .label-pre-exame {
            background: #F19958;
            color: #fff;
        }
        .label-recepcao {
            background: #627AAC;
            color: #fff;
        }

        ul>.active2 {
            border-bottom: 2px solid #8CDDCD;
            border-top: 2px solid #8CDDCD;

        }

        table tr td div.btn-group button.btn, table tr td div.btn-group a.btn, table tr th div.btn-group button.btn, table tr th div.btn-group a.btn {
            font-size: 1.3rem !important;
            padding: 2px 6px !important;
        }

        .select2-container--default .select2-results__option[aria-disabled=true] {
            color: #009688;
            font-weight: bold;
        }

</style>

