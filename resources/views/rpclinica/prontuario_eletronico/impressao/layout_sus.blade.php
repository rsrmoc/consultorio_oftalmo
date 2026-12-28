<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo')</title>
    {{-- Layout dos formulários do SUS: sem cabeçalho/rodapé fixos; cada formulário traz o próprio topo (logo da clínica + SUS) --}}
    <style>
        @page { margin: 38px 30px 38px 30px; }
        * { font-family: Helvetica, Arial, sans-serif; }
        body { font-size: 11px; color: #111827; margin: 0; }

        .sus-topo { width: 100%; border-collapse: collapse; }
        .sus-topo td { vertical-align: middle; padding: 0; }
        .sus-topo .logo img { max-height: 50px; max-width: 150px; }
        .sus-marca { font-size: 21px; font-weight: bold; color: #1f5fae; letter-spacing: -.5px; }
        .sus-titulo { text-align: center; font-size: 16.5px; font-weight: bold; margin: 12px 0 0 0; }
        .sus-subtitulo { text-align: center; font-size: 10px; font-weight: bold; color: #4b5563; margin-top: 6px; }

        .sus-secao { font-size: 7.5px; font-weight: bold; letter-spacing: .8px; text-transform: uppercase; color: #374151;
                     border-bottom: 1.5px solid #111827; padding-bottom: 5px; margin: 16px 0 8px 0; }

        table.form { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.form td { border: 1.2px solid #111827; padding: 5px 7px 6px 7px; vertical-align: top; }
        table.form tr.def td { border: 0; padding: 0; height: 0; }
        .r { font-size: 7.5px; font-weight: bold; color: #111827; }
        .v { font-size: 11px; margin-top: 4px; line-height: 1.35; }
        .v-peq { font-size: 8px; color: #4b5563; margin-top: 2px; }
        .lb { border-bottom: 1px solid #374151; height: 14px; }
        .lb-inline { display: inline-block; border-bottom: 1px solid #374151; height: 11px; vertical-align: bottom; }

        .cx { display: inline-block; width: 9px; height: 9px; border: 1px solid #111827; font-size: 8px; line-height: 9px;
              text-align: center; font-weight: bold; vertical-align: middle; margin-right: 4px; }
        .op { font-size: 11px; margin-top: 3px; }

        .assinatura { width: 46%; margin: 0 auto; border-top: 1.2px solid #111827; }
        .assinatura-texto { text-align: center; font-size: 9.5px; color: #374151; margin-top: 6px; }
        .nota { font-size: 8.5px; color: #374151; }

        .termo { font-size: 10.5px; line-height: 1.5; text-align: justify; }
        .termo p { margin: 0 0 7px 0; }
        .termo ul { margin: 0 0 7px 0; padding-left: 18px; }

        .ind-nome { font-size: 11.5px; font-weight: bold; }
        .ind-posologia { font-size: 10.5px; color: #374151; margin: 4px 0 0 17px; }
    </style>
</head>
<body>
    @yield('conteudo')
</body>
</html>
