<?php  session_start(); 
include ("conexiones.php");

    $encontrado="NO";
	$confirmado="NO";
    $txtcorreo=trim($_POST["txtcorreo"]);
	$btnenviar=$_POST["btnenviar"];
	$txtrespuesta=trim($_POST["txtrespuesta"]);
	$txtclave=trim($_POST["txtclave"]);
	$txtconfirma=trim($_POST["txtconfirma"]);
	
	if($btnenviar=="Enviar")
		{
		$coneccion = conectarse_escuela();
	    $consulta= "select * from usuarios where email='$txtcorreo'";
		$resultado= mysql_query($consulta,$coneccion);
		$nroresultados= mysql_num_rows($resultado);
		if($nroresultados>=1)
		  {
			$registros= mysql_fetch_array($resultado);
			$encontrado="SI";		
			$txtusuario=$registros['usuario'];		
			$txtpregunta=$registros['pregunta'];
		  }
			 else
			{
			  $txtcorreo="";
			  ?>
              <script>
			  alert('Correo Invalido...!!!');
              </script>
              <?php 
			  $txtcorreo="";
			  $encontrado="NO";
		     }
		}
		
		if (!empty($txtrespuesta))
		{
		 $coneccion = conectarse_escuela();
	  	  $consulta= "select * from usuarios where respuesta='$txtrespuesta' and email='$txtcorreo'";
		  $resultado= mysql_query($consulta,$coneccion);
		  $nroresultados= mysql_num_rows($resultado);
		  if($nroresultados>=1)
			{
			   $registros= mysql_fetch_array($resultado);
			   $confirmado="SI";				
			  }
				else
				{
				 $txtrespuesta="";
				  ?>
				  <script>
				  alert('Respuesta Secreta Incorrecta...!!!');
				  </script>
				  <?php 
				  $confirmado="NO";
				 }
		}
		if (!empty($txtclave) and !empty($txtconfirma))
		{
			if ($txtclave==$txtconfirma)
			{
			$txtclave=md5($txtclave);
			$coneccion = conectarse_escuela();
			 $consulta= "update usuarios set clave = ' ' where email ='".$txtcorreo."'";
		    $resultado= mysql_query($consulta,$coneccion);
			
	  	    $consulta= "update usuarios set clave = '$txtclave' where email ='".$txtcorreo."'";
		    $resultado= mysql_query($consulta,$coneccion);
		    $nroresultados= mysql_affected_rows($coneccion);
		    if($nroresultados>=1)
			  {
				  $txtclave="";
				  $txtconfirma="";
				  $txtrespuesta="";
				  $confirmado="NO";
				  $encontrado="NO";
				  $txtcorreo="";
				  ?>
				 <script>
				  alert('Datos Actualizados Exitosamente...!!!');
				   window.location.href = 'index.php';
				  </script>	
                 <?php	
			  }
			}
			else
			  {
				  $txtclave="";
				  $txtconfirma="";
				 ?>
                 
				 <script>
				  alert('Las Claves son Distintas...!!!');
				  </script>	
                 <?php	 
			  }
		}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es" lang="es" dir="ltr">
<head>
<META  NAME="robots" CONTENT="NOINDEX,FOLLOW">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<link rel="stylesheet" href="botones.css" type="text/css" media="screen" />
<title>Registrar Usuarios</title>
<style type="text/css">
<!--
body {
	background-image: url();
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
a:link {
	color: #000;
	text-decoration: none;
}
a:visited {
	text-decoration: none;
	color: #000;
}
a:hover {
	text-decoration: none;
	color: #000;
}
a:active {
	text-decoration: none;
	color: #000;
}
body,td,th {
	font-family: Verdana, Geneva, sans-serif;
	font-size: 12px;
}

div.formulario {
border: 1px solid #CCC;
-moz-border-radius: 15px;
-webkit-border-radius: 15px;
padding: 10px;
width:350px;


} 
-->
</style>
</head>

<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">

<br/><br/>
		<div align="center">
        <div class="formulario" >
      <form action="validar_clave.php" method="post" name="frmentrar" target="_top" id="frmentrar" >
        
        <table width="350" height="240" border="0" align="center" cellpadding="0" cellspacing="3" >
          <tr>
            <td height="60" colspan="2" align="center" ><img src="imagenes/escudo escuela.png"width="176" height="171" /></td>
          </tr>
          
          <tr>
            <td width="170" height="24" align="left" bgcolor="#F8F8F8" ><em><strong>Correo Electronico:</strong></em></td>
            <td width="171" height="24" align="left" bgcolor="#F8F8F8"  >
            <input name="txtcorreo" type="text" size="25" maxlength="40" id="txtcorreo" value="<?php echo $txtcorreo; ?>" /></td>
          </tr>
            <tr>
			
			<?php  if ($encontrado=="SI") {  ?>
            
            <td width="170" height="24" align="left" bgcolor="#F8F8F8" >
            <em><strong>Pregunta secreta:</strong></em></td>
            <td width="171" height="24" align="left" bgcolor="#F8F8F8"  >
            <input name="txtpregunta" type="text" size="25" maxlength="40" id="txtpregunta" value="<?php echo $txtpregunta; ?>" />
            </td>
          </tr>
            <tr>
            <td width="170" height="24" align="left" bgcolor="#F8F8F8"  >
            <em><strong>Respuesta Secreta:</strong></em></td>
            <td width="171" height="24" align="left" bgcolor="#F8F8F8"  >
            <input name="txtrespuesta" type="text" size="25" maxlength="40" id="txtrespuesta" value="<?php echo $txtrespuesta; ?>" />
            </td>
          </tr>
          
           <?php  }  ?>
          
          <?php  if ($confirmado=="SI")  {  ?>
          
          <td width="170" height="24" align="left" bgcolor="#F8F8F8"  >
            <em><strong><font color="#000099">Usuario:</font></strong></em></td>
            <td width="171" height="24" align="left" bgcolor="#F8F8F8" >
            <input name="txtusuario" type="text" disabled="disabled" id="txtclave" value="<?php echo $txtusuario; ?>" size="25" maxlength="40" readonly="readonly" />
            </td>
          </tr>
          
              <td width="170" height="24" align="left" bgcolor="#F8F8F8"  >
            <em><strong><font color="#000099">Nueva Contraseña:</font></strong></em></td>
            <td width="171" height="24" align="left" bgcolor="#F8F8F8" ><input name="txtclave" type="password" size="25" maxlength="40" id="txtclave" value="<?php echo $txtclave; ?>" /></td>
          </tr>
            <tr>
            <td width="170" height="24" align="left" bgcolor="#F8F8F8" >
            <em><strong><font color="#000099">Confirmar Contraseña:</font></strong></em></td>
            <td width="171" height="24" align="left" bgcolor="#F8F8F8" >
            <input name="txtconfirma" type="password" size="25" maxlength="40" id="txtconfirma" value="<?php echo $txtconfirma; ?>" />
            </td>
          </tr>
           <?php  }  ?>
          
          <tr>
            <td height="42" colspan="2" align="center" bgcolor="#F8F8F8" >
            <input type="submit" name="btnenviar" class="button medium red" value="Enviar" id="btnenviar" />
            </td>
          </tr>
        </table>
	</form>
</div>
</div>

<p align="center">
 
  
  <a href="index.php" target="_top">
<strong>[<font color="#000099">Volver</font> ]</strong></a>

 </p>

</body>
</html>