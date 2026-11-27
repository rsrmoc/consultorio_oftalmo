<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>XLS</title>
</head>

<body>
<?php
  
 header ("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
 header ("Last-Modified: " . gmdate("D,d M YH:i:s") . " GMT");
 header ("Cache-Control: no-cache, must-revalidate");
 header ("Pragma: no-cache");
 header ("Content-type: application/x-msexcel");
 header ("Content-Disposition: attachment; filename=\"xls_relacao_escala".date('d_m_Y_H_i').".xls\"" );
 header ("Content-Description: RPclinic " );
  
 
?>
 <style type="text/css">
    .blue {
        color: #0072c6 !important;
    }
    table{
        text-transform: uppercase;
    }
    .center{ text-align: center; }
    .right{ text-align: right;}
    .left{ text-align: left;}
	.red {
		color: red;
	}
</style> 
 <?php 
				 echo '
					 <table cellpadding="0" style="font-family: verdana,arial; font-size: 11px; text-align: left;" cellspacing="2" border="1">
					 <thead> 
					 <tr>
						  <th height="30" bgcolor="#E2E2E2">CODIGO</th>
						  <th bgcolor="#E2E2E2">DATA</th> 
						  <th bgcolor="#E2E2E2">HORA INICIAL</th>
						  <th bgcolor="#E2E2E2">HORA FINAL</th>
						  <th bgcolor="#E2E2E2">PROFISSIONAL</th>
						  <th bgcolor="#E2E2E2">NOME</th>
						  <th bgcolor="#E2E2E2">LOCALIDADE</th>
						  <th bgcolor="#E2E2E2">NOME</th>
						  <th bgcolor="#E2E2E2">CIDADE</th>
						  <th bgcolor="#E2E2E2">TIPO DE ESCALA</th> 
						  <th bgcolor="#E2E2E2">NOME</th>
						  <th bgcolor="#E2E2E2" >ESPECIALIDADE</th> 
						  <th bgcolor="#E2E2E2">NOME</th>
						  <th bgcolor="#E2E2E2">QTDE.AGENDADO</th>
						  <th bgcolor="#E2E2E2">QTDE.LOCALIDADE</th>
						  <th bgcolor="#E2E2E2">QTDE.ESCALA</th>
						  <th bgcolor="#E2E2E2">FORMA DE PAGAMENTO</th>
						  <th bgcolor="#E2E2E2">SITUAÇÃO</th>
						  <th bgcolor="#E2E2E2">CODIGO DA PRODUÇÃO</th>
						  <th bgcolor="#E2E2E2">USUARIO ESCALA</th> 
					 </tr> 
					 </thead>
					 <tbody>
				 ';
		 
			 
				 foreach ($request['query'] as $val) {
					 echo ' 
					 <tr> 
						<td>'.$val->cd_escala_medica.'</td>
						<td>'.$val->dt_escala.'</td>
						<td>'.$val->hr_inicial.'</td>
						<td>'.$val->hr_final.'</td> 
						<td>'.$val->cd_profissional.'</td>
						<td>'.($val->profissional?->nm_profissional ?? '').'</td> 
						<td>'.$val->cd_escala_localidade.'</td> 
						<td>'.$val->localidade?->nm_localidade.'</td>
						<td>'.$val->localidade?->ds_cidade.'</td> 
						<td>'.$val->cd_escala_tipo.'</td>  
						<td>'.$val->tipo_escala?->nm_tipo_escala.'</td>  
						<td>'.$val->cd_especialidade.'</td>  
						<td>'.$val->especialidade?->nm_especialidade.'</td>     
						<td>'.$val->qtde_escala.'</td>  
						<td>'.$val->qtde_localidade.'</td>  
						<td>'.$val->qtde_final.'</td>   
						<td>'.$val->pagamento.'</td>   
						<td>'.$val->situacao.'</td>   
						<td>'.$val->cd_producao_medica.'</td>  
						<td>'.$val->usuario?->email.'</td>  
					 </tr>'; 
				 }

				 echo '
					 </tbody>
					 </table>';
				 
	
 ?>
</body>
</html>
