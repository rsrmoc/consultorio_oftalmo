<html>
<head>
  <style>
    @font-face {
        font-family: 'RobotoLocal';
        font-style: normal;
        font-weight: 400;
        src: url('painel_chamada/font/roboto/Roboto-Regular.ttf') format('truetype');
    }
    @font-face {
        font-family: 'RobotoLocal';
        font-style: normal;
        font-weight: 700;
        src: url('painel_chamada/font/roboto/Roboto-Bold.ttf') format('truetype');
    }
    @font-face {
        font-family: 'RobotoLocal';
        font-style: normal;
        font-weight: 300;
        src: url('painel_chamada/font/roboto/Roboto-Light.ttf') format('truetype');
    }
    * {
        font-family: 'RobotoLocal', sans-serif;
    }
    @page { margin: 210px 20px; }
    header {
        position: fixed;
        top: -200px;
        left: 0px; right: 0px;
        height: 190px;
        z-index: 1;
    }
    footer {
        position: fixed;
        bottom: -200px;
        left: 0px;
        right: 0px;
        height: 100px;
        z-index: 1;
        font-weight: 600;
        font-style: italic;
        color: {{ ($empresa->color_footer) ? $empresa->color_footer : '#070a09' }};
        text-align: center;
        line-height: 20px;
    }
    .pagina { page-break-after: never; }
    p {
        display: block;
        margin-block-start: 0em;
        margin-block-end: 0em;
        margin-inline-start: 0px;
        margin-inline-end: 0px;
        unicode-bidi: isolate;
    }
    @if($Rascunho==false)
        .watermark {
            position: fixed;
            top: -210px;
            left: -20px;
            right: -20px;
            bottom: -210px;
            background-image: url('assets/images/timbrado.jpg');
            background-repeat: no-repeat;
            background-position: center center;
            background-size: 100% 100%;
            opacity: 1;
            z-index: 0;
        }
    @else
        .watermark {
            position: fixed;
            top: -210px;
            left: -20px;
            right: -20px;
            bottom: -210px;
            background-image: url('assets/images/timbrado_rascunho.jpg');
            background-repeat: no-repeat;
            background-position: center center;
            background-size: 100% 100%;
            opacity: 1;
            z-index: 0;
        }
    @endif

    main {
        position: relative;
        z-index: 1;
        font-size: 14px;
    }


  </style>
</head>

    <body >

    <div class="watermark">
    </div>

    <header>

        <table   border="0" width="100%" style="margin-top: 16px;  "  >
            <tr>
                <td width="20%"  style="text-align:left;">
                    <img src = "data:{{$empresa->type_logo}};base64,{{$empresa->logo}}" height="{{ $empresa->laudo_img_height }}" style="max-height: 80px;"  >
                </td>
                <td  width="60%" style="text-align: center; font-style: italic; font-size: 23px; line-height: 25px; color: {{ ($empresa->color_footer) ? $empresa->color_footer : '#070a09' }}; font-weight: 400">
                    {{ $empresa->laudo_titulo }}<br>
                    <span style="font-size: 19px;font-weight: normal "> {{ $empresa->laudo_sub_titulo }} </span>
                </td>
                <td width="20%"  style="text-align:right;">
                </td>
            </tr>
        </table>

        <table   border="0" cellpadding="3" cellspacing="3" width="100%"
            style="font-size: 12px; padding: 0px; padding-left: 4px; padding-top: 8px;">
            <tr>
                <td width="10%" style="text-align: left; font-size: 13px; line-height: 8px;">
                    <b>Paciente: </b>
                </td>
                <td width="60%"   style="text-align: left; font-size: 13px; line-height: 8px;">
                {{ $item->atendimento?->paciente?->nm_paciente }}
                </td>
                <td width="22%" style="text-align: left; font-size: 13px; line-height: 8px;">
                    <b>Data de Nascimento: </b>
                </td>
                <td width="18%"   style="text-align: left; font-size: 13px; line-height: 8px;">
                    {{ ($item->atendimento?->paciente?->dt_nasc) ? formatDate($item->atendimento?->paciente?->dt_nasc) : ' -- ' }}
                </td>
            </tr>
        </table>

        <table   border="0" cellpadding="3" cellspacing="3" width="100%"
            style="font-size: 14px; padding: 0px; padding-left: 4px;">
            <tr>
                <td width="18%" style="text-align: left; font-size: 13px; line-height: 8px;">
                    <b>Solicitante: Dr.(a): </b>
                </td>
                <td width="52%" style="text-align: left; font-size: 13px; line-height: 8px;">
                    --
                </td>
                <td width="22%" style="text-align: left; font-size: 13px; line-height: 8px;">
                    <b>Data de Realização: </b>
                </td>
                <td width="18%" style="text-align: left; font-size: 13px; line-height: 8px;">
                    {{ ($item->dt_laudo) ? formatDate($item->dt_laudo) : ' -- ' }}
                </td>
            </tr>
        </table>

        <table   border="0" cellpadding="3" cellspacing="3" width="100%"
            style="font-size: 14px; padding: 0px; padding-left: 4px; ">
            <tr>
                <td width="10%" style="text-align: left; font-size: 13px; line-height: 8px;">
                    <b>Convênio:  </b>
                </td>
                <td width="60%"   style="text-align: left; font-size: 13px; line-height: 8px;">
                    {{ $item->atendimento?->convenio?->nm_convenio   }}
                </td>
                <td width="22%" style="text-align: left; font-size: 13px; line-height: 8px;"><b>Codigo: </b>
                </td>
                <td width="18%"   style="text-align: left; font-size: 13px; line-height: 8px;">
                    {{  str_pad($item->cd_agendamento_item , 8 , '0' , STR_PAD_LEFT)   }}
                </td>
            </tr>
        </table>
            <hr style="border-bottom: 1px solid #070a09; ">   <br>
        <table   border="0" cellpadding="3" cellspacing="3" width="100%"
        style="font-size: 14px; padding: 0px; padding-left: 4px; margin-top:  ">
        <tr>
            <td width="100%" style="text-align: center; font-size: 16px; line-height: 10px; font-style: italic">
                <b>{{ $item->exame?->nm_exame }}  </b>
            </td>
        </tr>
        </table>

    </header>

    <footer>


        <br><br>
        <table width="100%" style="text-align: center;   font-size: 15px;
            line-height: 13px; ">
            <tr>
                <td width="30%" style="text-align: left;font-size: 9px; color: #ffffff;">

                </td>
                <td width="40%" style="text-align: center">

                </td>
                <td width="30%" style="text-align: right;font-size: 10px;line-height: 13px; color: #ffffff;">
                    Data Liberação: {{ date('d/d/Y H:i')}} <br>
                    Liberação:  {{ (isset($item->usuario_laudo) ? $item->usuario_laudo : ' -- ') }}<br>
                    Data da Impressão: {{ date('d/d/Y H:i')}} <br>
                    Impresso: {{ (isset($usuario->cd_usuario) ? $usuario->cd_usuario : ' externo ') }}

                </td>
            </tr>
        </table>

    </footer>

    <main >

        <p class="pagina"> {!! $item->conteudo_laudo !!}   </p>

        <table width="100%" style="text-align: center;color: black" >
            <tr>
                <td style="text-align: center; line-height: 18px;">
            @if($item->atendimento?->profissional?->tp_assinatura)
                <img src = "data:{{$item->atendimento?->profissional->tp_assinatura}};base64,{{$item->atendimento?->profissional->assinatura}}"
                    style="max-width: 70px;text-align: center;"  /><br>
            @else
            <br><br><br>
            @endif
                _____________________________________________<br>
                {{ $item->atendimento?->profissional->nm_profissional }}<br>
                <spam style="font-size: 14px">{{ ($item->atendimento?->profissional->conselho) ? $item->atendimento?->profissional->conselho.' - ' : null }}
                {{ ($item->atendimento?->profissional->crm) ? $item->atendimento?->profissional->crm : null }} </spam>
                </td>
            </tr>
        </table>

        @if($Imagens)
        <div style="page-break-after: always"></div>
        <div style="text-align: center;">
            <h4 style="text-align: center;font-weight: bold; font-style: italic; padding-top: 20px;"> Imagens </h4>
            @foreach($Imagens as $key => $img)
                    @if($key>0)
                        <img src="{{ $img['conteudo_img'] }}" style="display: block; margin: 0 auto; max-height: 600px; max-width: 100%; padding-top: 45px;"   >
                    @else
                        <img src="{{ $img['conteudo_img'] }}" style="display: block; margin: 0 auto; max-height: 600px; max-width: 100%;"   >
                    @endif
            @endforeach
        </div>
        @endif
    </main>

</body>
</html>
