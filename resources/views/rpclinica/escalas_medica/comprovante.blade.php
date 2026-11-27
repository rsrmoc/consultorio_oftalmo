

 <?php


// 1. Decodificar a string
$pdfDecodificado =  ($fileUrl);

// 2. Definir cabeçalhos para PDF
header('Content-Type: application/pdf');

echo $pdfDecodificado;


