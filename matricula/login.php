<?php
 /* session_start();
  $_SESSION['idr_session'] = $idr_session ?? null;
  $_SESSION['org_session'] = $org_session ?? null;
  $_SESSION['dt_session'] = $dt_session ?? null;
  $_SESSION['name_session'] = $name_session ?? null;
  $_SESSION['pass_session'] = $pass_session ?? null;*/
?>


<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Matricular Alunos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../folha.css" rel="stylesheet" type="text/css">
<link href="../folha.css" rel="stylesheet" type="text/css">
</head>

<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<div align="left"> 
  <table width="100%" border="0">
    <tr> 
      <td> <form action="valida.php" method="post" name="login" id="login">
          <div align="center"> 
            <table width="300" border="1" cellspacing="0" bordercolor="#000000">
              <tr> 
                <td><table width="300" border="0" cellspacing="0">
                    <tr bgcolor="#0066CC"> 
                      <td colspan="3"> <div align="center"></div>
                        <div align="center"><font color="#FFFFFF" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>R.A. 
                          ALUNO </strong></font></div></td>
                    </tr>
                    <tr> 
                      <td width="102"><div align="right"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">R.A.: 
                          </font></div></td>
                      <td width="134"> <div align="left"> 
                          <input name="ra" type="text" id="ra" size="10" maxlength="8" class="">
                        </div></td>
                      <td width="58"><div align="right"></div></td>
                    </tr>
                    <tr> 
                      <td colspan="3"><div align="center"> 
                          <input type="submit" value="Buscar">
                        </div></td>
                    </tr>
                  </table></td>
              </tr>
            </table>
          </div>
        </form>
        <a href="http://www.opensource.org/docs/definition.php" target="_blank"> 
        </a> </td>
    </tr>
  </table>
  
</div>
</body>
</html>