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
						  <th bgcolor="#E2E2E2">PROFISSIONAL</th>
						  <th bgcolor="#E2E2E2">NOME</th>
						  <th bgcolor="#E2E2E2">VALOR</th>
						  <th bgcolor="#E2E2E2">SITUACAO</th>
						  <th bgcolor="#E2E2E2">DATA CADASTRO</th>
						  <th bgcolor="#E2E2E2">USUARIO</th> 
					 </tr> 
					 </thead>
					 <tbody>
				 ';
		 
			 
				 foreach ($request['query'] as $val) {
					 echo ' 
					 <tr> 
						<td>'.$val->cd_repasse.'</td>
						<td>'.$val->dt_repasse.'</td> 
						<td>'.$val->cd_profissional.'</td>
						<td>'.($val->profissional?->nm_profissional ?? '').'</td> 
						<td>'.number_format($val->vl_repasse, 2, ',', '.').'</td>    
						<td>'.$val->situacao.'</td>  
						<td>'.$val->created_at.'</td>        
						<td>'.$val->usuario?->email.'</td>  
					 </tr>'; 
				 }

				 echo '
					 </tbody>
					 </table>';
				 
	
 ?>
</body>
</html>
