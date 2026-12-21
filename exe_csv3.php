<html>
<head>
<title>ATUALIZA&Ccedil;&Atilde;O DO SISTEMA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php
$ip=$_SERVER['REMOTE_ADDR']; 
$tabela=$_POST["tabela"];
$csv=$_POST["arquivo"];
$data=date("d/m/Y H:i:s");
$ascii="\\";


$csv_r="upload/".$csv;
echo "Carregar o aquivo \"";
echo $csv_r; 



?>
</body>
</html>
