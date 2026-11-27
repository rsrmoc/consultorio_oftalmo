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
				 ';


				foreach ($request['query'] as $val) {
					 echo '
					 <thead>
					 <tr>
						  <th height="25" bgcolor="#E2E2E2">Repasse</th>
						  <th bgcolor="#E2E2E2">Competência</th>
						  <th bgcolor="#E2E2E2">Profissional</th>
						  <th bgcolor="#E2E2E2">Data Cadastro</th>
						  <th bgcolor="#E2E2E2">Situação</th>
						  <th bgcolor="#E2E2E2">Data de Previsão</th>
						  <th bgcolor="#E2E2E2">Data de Pagamento</th>
						  <th bgcolor="#E2E2E2">Valor Bruto</th>
						  <th bgcolor="#E2E2E2">Valor Líquido</th>
					 </tr>
					 </thead>
					 <tbody>
					 <tr>
						<td><b>'.$val->cd_repasse.'</b></td>
						<td>'.$val->dt_repasse.'</td>
						<td>'.($val->profissional?->nm_profissional ?? '').'</td>
						<td>'.$val->created_at.'</td>
						<td>'.$val->situacao.'</td>
						<td>'.$val->dt_previsao.'</td>
						<td>'.$val->dt_pagamento.'</td>
						<td>'.number_format($val->vl_repasse, 2, ',', '.').'</td>
						<td>'.number_format($val->vl_liquido, 2, ',', '.').'</td>
					 </tr>';
                     if(count($val->tab_rateio) > 0){
                        echo '
                        <tr>
                            <th></th>
                            <th>Codigo Procedimento</th>
                            <th>Descrição Procedimento</th>
                            <th>Localidade</th>
                            <th>Qtde</th>
                            <th>Valor Unit. </th>
                            <th>Valor Total</th>
                            <th></th>
                            <th></th>
                        </tr>';
                        foreach ($val->tab_rateio ?? [] as $itens) {
                            echo '
                            <tr>
                                <td></td>
                                <td>'.$itens->cod_proc.'</td>
                                <td>'.$itens->nm_proc.'</td>
                                <td>'.$itens->nm_localidade.'</td>
                                <td>'.$itens->qtde.'</td>
                                <td>'.number_format($itens->vl_unitario, 2, ',', '.').'</td>
                                <td>'.number_format($itens->vl_total, 2, ',', '.').'</td>
                                <td></td>
                                <td></td>
                            </tr>';
                        }
                     }
                     echo '</tbody>';

				}

				 echo '

					 </table>';


 ?>
</body>
</html>
