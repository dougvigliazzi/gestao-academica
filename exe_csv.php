<html>
<head>
<title>Recebe Upload</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body bgcolor="#FFFFFF">
<strong><font size="4" face="Verdana, Arial, Helvetica, sans-serif">Confirmação 
de dados:</font></strong> <p></p><FONT color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
<?php
$ip=$_SERVER['REMOTE_ADDR'];

$tabela=$_POST["tabela"];
$arq=$_FILES["arquivo_csv"];
$datahora=date("d/m/Y - h:i:s");";

echo "<br><B>Arquivo:</B> ".$arq['name'];
echo "<br><B>Tamanho:</B> ".$arq['size'];
echo "<br><B>Tipo:</B> ".$arq['type'];
echo "<br><B>Diretório temporário:</B> ".$arq['tmp_name'];
echo "<br><B>Erro:</B> ".$arq['error'];
echo "<br><B>Data/hora:</B> $datahora -- <B>IP:</B> $ip";
copy($arq['tmp_name'],"upload/".$arq['name']);

//$csv=$_POST["escreve"];


?>
<form action="exe_csv2.php" method="post">
  <input name="arquivo" type="hidden" value="<?php echo $arq['name']; ?>">
  <input name="tabela" type="hidden" value="<?php echo $tabela; ?>">
  <input name="datahora" type="hidden" value="<?php echo $datahora; ?>"><p></p>
  <input type="submit" value="CONFIRMAR INCLUS&Atilde;O">
</form>
</FONT> 
</body>
</html>
