<?php session_start(); ?>
<html>
<head>
<?php require_once __DIR__ . '/../mysql_compat.php'; 
$disc=$_GET["disc"];
$ra=$_GET["ra"];
$quem=$_GET["quem"];
$sem=$_GET["sem"];
$nome=$_GET["nome"];
$nome_s=$nome;
$SID=session_id();

$nome=$_SESSION["nome"];

//abre conexão com o banco
include "../conexao.php";


$hoje = date("d/m/Y - h:i");

?>

<title>Disciplinas matriculadas</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<?php
//seleciona registros
$sqltemp="select * from ra_disc inner join doc_disc on ra_disc.id_doc_disc=doc_disc.id_doc_disc where ra = '$ra' and ra_disc.semestre = '$sem' order by disciplina";
$rstemp_query=mysql_query($sqltemp,$conexao);
$totalreg=mysql_num_rows($rstemp_query);


$sql_rer="select * from ra_disc_rer inner join doc_disc on ra_disc_rer.id_doc_disc=doc_disc.id_doc_disc where ra = '$ra' and ra_disc_rer.semestre = '$sem' order by disciplina";
$rs_rer_query=mysql_query($sql_rer,$conexao);
$totalreg_rer=mysql_num_rows($rs_rer_query);

$soma="select sum(creditos) from ra_disc where ra ='$ra' and semestre = '$sem'";
$rs_soma=mysql_query($soma,$conexao);
$tsoma=mysql_result($rs_soma,0);

?>
<table width="100%" border="0">
  <tr> 
    <td><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong> 
      <div align="center">Disciplinas matriculadas para o [<font color="#0066CC"> 
        R.A. 
        <?php   echo $ra ; echo $nome;?>
        </font>] </div>
      </strong></font> <table width="100%" border="1" cellpadding="1" cellspacing="0" bordercolor="#000000">
        <tr bgcolor="#CCCCCC"> 
          <td> <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Disciplinas 
              e N&ordm; Total de disciplinas escolhidas: [ 
              <?php   echo $totalreg ; ?>
              ] </strong></font></div>
            <div align="center"></div></td>
          <td width="10%" colspan="2"> <div align="center"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
              <strong>Cr&eacute;d:</strong> </font></div></td>
        </tr>
        <tr> 
          <td><div align="right"><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Total 
              de cr&eacute;ditos: </font></strong></div></td>
          <td colspan="2"><div align="center"><strong><font size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
              <?php  echo $tsoma; ?>
              </font></strong> </div></td>
        </tr>
        <?php 
			//escreve os registros selecionados
	   		while($rstemp=mysql_fetch_array($rstemp_query) ){
			$id=$rstemp["id_doc_disc"];
				?>
        <tr> 
          <td> <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"></font></div>
            <font size="1" face="Verdana, Arial, Helvetica, sans-serif"><strong><?php echo strtoupper($rstemp["disciplina"]); ?></strong></font></td>
          <td width="5%"> <div align="center"><font size="1" face="Verdana, Arial, Helvetica, sans-serif"><b> 
              <?php echo $rstemp["creditos"]; ?></b></font><br>
            </div></td>
          <td width="5%">
<?php
$nota=$rstemp["nota"];
if($nota<>""||$nota<>NULL){
?>
&nbsp;
<?php } else { ?><a href="excluir_exe.php?ra=<?php echo $ra;?>&disciplina=<?php echo $rstemp["disciplina"]; ?>&disc=<?php echo $id;?>&sem=<?php echo $sem; ?>&nome=<?php echo $nome_s;?>"><img src="imagens/x.gif" width="19" height="19" border="0" title="Apagar" alt="Remover"></a><?php } ?></td>
          <?php }  
		$rstemp=null;

?>
        </tr>
      </table></td>
  </tr>
  <tr> 
    <td height="10">&nbsp;</td>
  </tr>
  <tr>
    <td><table width="100%" border="1" cellpadding="1" cellspacing="0" bordercolor="#000000">
        <tr bgcolor="#CCCCCC"> 
          <td> <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Disciplinas 
              RER e N&ordm; Total de disciplinas: [ 
              <?php   echo $totalreg_rer ; ?>
              ] </strong></font></div>
            <div align="center"></div></td>
          <td width="10%"> <div align="center"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"> 
              <strong>Cr&eacute;d:</strong> </font></div></td>
        </tr>
        <?php 
				//escreve os registros selecionados
	   			while($rs_rer=mysql_fetch_array($rs_rer_query) ){
				$idr=$rs_rer["id_doc_disc"];
				$dsc=$rs_rer["disciplina"]; 
				?>
        <tr> 
          <td> <div align="left"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"></font></div>
            <font size="1" face="Verdana, Arial, Helvetica, sans-serif"><strong><?php echo strtoupper($rs_rer["disciplina"]); ?></strong></font></td>
          <td> <div align="center"><font size="1" face="Verdana, Arial, Helvetica, sans-serif"><b> 
              </b></font></div>
            <div align="center"><a href="excluir_rer_exe.php?ra=<?php echo $ra;?>&disciplina=<?php echo $dsc; ?>&disc=<?php echo $idr;?>&sem=<?php echo $sem;?>&nome=<?php echo $nome_s;?>"><img src="imagens/x.gif" width="19" height="19" border="0" title="Apagar" alt="Remover"></a></div></td>
          <?php }  
		$rs_rer=null;

		mysql_close($conexao);
		$conexao=null;


?>
        </tr>
      </table></td>
  </tr>
</table>
<tr> 
              
  <td>&nbsp; </td>
</tr>
<div align="center"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong></table> 

  <a href="finaliza.php?ra=<?php echo $ra; ?>&sem=<?php echo $sem; ?>&nome=<?php echo $nome_s;?>">Concluir</a> </strong></font> </div>

</body>
</html>
