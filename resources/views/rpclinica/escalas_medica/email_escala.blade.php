<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Email</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, Helvetica, sans-serif;">

  <!-- Container principal -->
  <table align="center" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; margin:0 auto; background-color:#ffffff;">
    
    <!-- Cabeçalho -->
    <tr>
      <td style="padding:20px; text-align:center; background-color:#2f80ed; color:#ffffff;">
        <h1 style="margin:0; font-size:24px;">Confirmação de Agendamento </h1>
        <p style="margin:5px 0 0 0; font-size:14px; font-style: italic;">Codigo da Escala: {{ isset($dadosEmail->cd_escala_medica) ? $dadosEmail->cd_escala_medica : ' -- '}}</p>
      </td>
    </tr>

    <!-- Conteúdo -->
    <tr>
      <td style="padding:30px; color:#333333;">
        <h2 style="margin-top:0;font-size:20px;">Prezado {{ isset($dadosEmail->profissional->nm_profissional) ? $dadosEmail->profissional->nm_profissional : ' -- '}},</h2>
        <p style="font-size:16px; line-height:1.5;"> 
			Informamos que foi realizado o agendamento de sua **escala de plantão**, conforme os dados abaixo: <br><br>

			📅 **Data:** {{ isset($dadosEmail->data) ? $dadosEmail->data : ' -- '}}<br>
			⏰ **Horário:** das {{ isset($dadosEmail->hri) ? $dadosEmail->hri : ' -- '}} às {{ isset($dadosEmail->hrf) ? $dadosEmail->hrf : ' -- '}}<br>
			📍 **Cidade:** {{ isset($dadosEmail->localidade->ds_cidade) ? $dadosEmail->localidade->ds_cidade : ' -- '}}<br>
			🏥 **Instituição:** {{ isset($dadosEmail->localidade->nm_localidade) ? $dadosEmail->localidade->nm_localidade : ' -- '}}<br><br>

			Para confirmar este agendamento, por favor, utilize uma das opções abaixo:<br><br>

			* Clique no botão abaixo:<br><br>

			* Ou acesse o aplicativo pelo endereço informado.<br>
			 <a href="https://institutoadonhiran.rpclinic.app.br/app_rpclinic/login"> [ https://institutoadonhiran.rpclinic.app.br/app_rpclinic/login ] </a><br><br>

      @if($request['obs'])
        <p>{{$request['obs']}}</p>
      @endif

      @if($dadosEmail->informativo)
        <p>{{$dadosEmail->informativo}}</p>
      @endif
      
			Em caso de dúvidas ou necessidade de ajustes, ficamos à disposição.<br><br>

			Atenciosamente,<br>
			Instituto Adonhiran de Assistência à Saúde<br>

        </p>

     

        <!-- Botão -->
        <table cellpadding="0" cellspacing="0" style="margin:20px 0;">
          <tr>
            <td style="background-color:#2f80ed; padding:12px 24px; border-radius:4px;">
              <a href="{{ $link }}"
                 style="color:#ffffff; text-decoration:none; font-size:16px;">
                Confirmar Agendamento
              </a>
            </td>
          </tr>
        </table>

        <p style="font-size:14px; color:#666666;"> 
          Esta é uma comunicação automática, favor não responder este e-mail.
        </p>
      </td>
    </tr>

    <!-- Rodapé -->
    <tr>
      <td style="padding:20px; text-align:center; background-color:#f4f4f4; color:#777777; font-size:12px;">
        <p style="margin:0;">©2021 - RPclinic</p>
       
      </td>
    </tr>

  </table>

</body>
</html>