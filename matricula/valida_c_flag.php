<html>
<head>

<title>Sistema Matr&iacute;cula</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<?php require_once __DIR__ . '/../mysql_compat.php'; 
//registro de session
  session_start();
  $_SESSION['nome_s'] = $nome_s ?? null;
  $_SESSION['ra_s'] = $ra_s ?? null;
  
  
$name_session=$_POST["ra"];
$pass_session=$_POST["chave"];


$dbname="notas";
$ra=$name_session;
$senha=$pass_session;

//abre conexão com o banco
include "../conexao.php";


$sql_controle="select * from controle_ra where ra LIKE '$ra'";
$rs_controle=mysql_query($sql_controle,$conexao);
$rs_c=mysql_fetch_array($rs_controle);


//busca pelo aluno;
$sqltemp="select * from aluno where ra LIKE '$ra'";

//Testa Matricula
//if($rs_c==0){

$rstemp=$rstemp_query=mysql_query(($sqltemp),$conexao);
$rstemp=mysql_fetch_array($rstemp_query);
if (($rstemp==0)){
?>
<body>
<div align="center"><b><font size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
  <?php   echo $nome; ?>
  </font></b><font size="2" face="Verdana, Arial, Helvetica, sans-serif">, você 
  não é um usuário cadastrado em nosso SISTEMA!<br>
  Tente <A href='login.php'>Conectar-se</a> novamente como um usuário válido 
  <?php   exit();
}

// VALIDACAO ORIGINA/
if ($rstemp["senha"]<>$senha||$rstemp["senha"]=='12345'){

//if ($rstemp["senha"]<>$senha){
?>
<div align="center"> 
  <B>SENHA INVÁLIDA OU NECESSITA ALTERAR A SENHA INICIAL '12345'. <br>ENTRE NO SISTEMA DE NOTAS E FAÇA A ALTERAÇÃO!</B><br>
  Tente <A href='login.php'>Conectar-se</a> novamente. </font> </div>
<p align="center"> <font size="2" face="Verdana, Arial, Helvetica, sans-serif"> 

  <?php
}
  else
{

$name_session=$ra;
$pass_session=$senha;
$ip_session=$_SERVER['REMOTE_ADDR'];
$SID=session_id();
echo "<center>
<font size=2 face='Verdana, Arial, Helvetica, sans-serif'><b> Você é: ";
echo $rstemp["nome"];
echo " - R.A.: ";
echo $ra;
$semestre=$rstemp["semestre"];
echo " semestre: $semestre";
echo " - Seu IP está sendo registrado como: ";
//echo $data_session=$data;
echo $ip_session;
//session.save('$name_session');
?></b>
  </font> </div>
<form action="entrada.php" method="post" name="login">
  <div align="center"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
    <input name="ra" value="<?php echo $SID; ?>" type="hidden">
    <input name="ra" value="<?php echo $nome; ?>" type="hidden">
	<input name="sem" value="<?php echo $semestre; ?>" type="hidden">
    <input name="nome" value="<?php echo $rstemp["nome"];?>" type="hidden">
    <input type="submit" value="Conectar">
    </font> </div>
</form>
<p align="center"> <font size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
  <?php }
/* 
}else{
echo "<h2 align=center>Impossível acessar o sistema, sua <font color=red>MATRÍCULA </font>já foi realizada! <p>Em caso de problemas contactar a Secretaria Acadêmica!</h2>";
}*/
mysql_close($conexao);
?>
  </font> 
</body>
</html>
