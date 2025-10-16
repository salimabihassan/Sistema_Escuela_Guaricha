<?php  
include ("conexiones.php");
$nac_prof=trim($_POST['nac_prof']);
 $ci_prof=($_POST['ci_prof']);
 $nom_prof=$_POST['nom_prof'];
 $nivel=$_POST['nivel'];
 $button=$_POST['button'];




 switch ($button) {

 case "Guardar": //caso buscar
	  
	  //validar datos
	 
	 
	 if(empty($nac_prof)){
			?>
<script>
            alert('Debe seleccionar una Nacionalidad ');
            </script>
            <?php
			$button="";
		  break;
			}
			
			
	 if(empty($ci_prof)){
			?>
<script>
            alert('Debe seleccionar Cedula Valida...');
            </script>
            <?php
			$button="";
		  break;
			}
	  
	  
	  ///////////////
	  
	  
	  
	  //3. se establece la intrucción sqlç
	  
	  $conexion=conectarse_escuela();
	  $consulta_buscar="SELECT * FROM usuarios WHERE cedula='$ci_prof'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  if ($total_buscar>0){
		  
		  $conexion=conectarse_escuela();
		$consulta="update usuarios set nivel='$nivel'
		                   where cedula='$ci_prof'";
		$resultado= mysql_query($consulta,$conexion);
		$total= mysql_affected_rows($conexion);
		if ($total>0){
						?>
<script>
            alert('Actualización realizada con exito');
            </script>
            <?php
			$button="";
		}
		  
		  
		  	  }
		  break;

 case "Buscar": //caso buscar
	  
	  //validar datos
	 
	 
	 if(empty($nac_prof)){
			?>
<script>
            alert('Debe seleccionar una Nacionalidad ');
            </script>
            <?php
			$button="";
		  break;
			}
			
			
	 if(empty($ci_prof)){
			?>
<script>
            alert('Debe seleccionar Cedula Valida...');
            </script>
            <?php
			$button="";
		  break;
			}
	  
	  
	  ///////////////
	  
	  
	  
	  //3. se establece la intrucción sql
	  
	  $conexion=conectarse_escuela();
	  $consulta_buscar_usu="SELECT * FROM usuarios WHERE cedula='$ci_prof'";
	  $resultado_buscar_usu=mysql_query($consulta_buscar_usu,$conexion);
	  $total_buscar_usu=mysql_num_rows($resultado_buscar_usu);
	  
	  if ($total_buscar_usu>0){
	$datos_buscar_usu=mysql_fetch_array($resultado_buscar_usu);
	  $conexion=conectarse_escuela();
	  $consulta_buscar="SELECT * FROM prof WHERE ci_prof='$ci_prof' and nac_prof='$nac_prof'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
	
	  	 $datos_buscar=mysql_fetch_array($resultado_buscar);
		  $retirado=$datos_buscar['retirado'];
		  if ($retirado==0){
		   $nom_prof=$datos_buscar['nom_prof'];
		   $nivel=$datos_buscar_usu['nivel'];
	       }
		  else{
			  ?>
        <script>
            alert('Este Nro. de Cedula fue eliminado de la Base de Datos, Para Recuperarlo Vaya a la Papelera de Reciclaje...!!!');
        </script>
            <?php
		    $nom_prof="";
		  }
			  break;
		 
		 }
		else{
			
			 $id_prof="";
		    $nom_prof="";
		    $dir_prof="";
		    $tlf_prof="";
			
		?>
        
        	
<script>
            alert('Cedula No Registrada...!!!');
            </script>
            <?php
		}
	  }else{?>
<script>
            alert('Cedula No Registrada como usuario...!!!');
            </script>
            <?php
			 $nom_prof="";
		    $nivel="";
		     }
		break;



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
      <form action="cambio_nivel.php" method="post" name="frmentrar" id="frmentrar" >
        
        <table width="346" height="192" border="0" align="center" cellpadding="0" cellspacing="3" >
          <tr>
            <td height="60" colspan="2" align="center" ><img src="imagenes/escudo escuela.png"width="179" height="172" /></td>
          </tr>
          
          <tr>
            <td width="121" height="24" align="left" bgcolor="#F8F8F8" ><em><strong>Cédula:</strong></em></td>
            <td width="216" height="24" align="left" bgcolor="#F8F8F8"  >
            <select name="nac_prof" size="1" id="nac_prof">
              <option value=" "></option>
              <option value="V-" <?php if ($nac_prof=='V-') {echo "selected='selected'"; }?>>V-</option>
              <option value="E-" <?php if ($nac_prof=='E-') {echo "selected='selected'"; }?>>E-</option>
            </select>
            <input name="ci_prof" type="text" id="ci_prof" value="<?php echo $ci_prof;?>" maxlength="9" size="15" />
            <input type="submit" name="button" id="button" value="Buscar" /></td>
          </tr>
            <tr>
			
			
            <td width="121" height="24" align="left" bgcolor="#F8F8F8" >
            <em><strong>Nombre:</strong></em></td>
            <td width="216" height="24" align="left" bgcolor="#F8F8F8"  ><input name="nom_prof" type="text" id="nom_prof" value="<?php echo $nom_prof;?>" size="35" maxlength="80" /></td>
          </tr>
            <tr>
            <td width="121" height="24" align="left" bgcolor="#F8F8F8"  >
            <em><strong>Nivel de Acceso:</strong></em></td>
            <td width="216" height="24" align="left" bgcolor="#F8F8F8"  ><label for="nivel"></label>
              <select name="nivel" id="nivel">
                <option value="1"<?php if ($nivel=='') {echo "selected='selected'"; }?>></option>
                <option value="1"<?php if ($nivel=='1') {echo "selected='selected'"; }?>>Administrador</option>
                <option value="0"<?php if ($nivel=='0') {echo "selected='selected'"; }?>>Usuario Consultor</option>
              </select></td>
          </tr>
          
          <tr>
            <td height="42" colspan="2" align="center" bgcolor="#F8F8F8" >
            <input type="submit" name="button" class="button medium red" value="Guardar" id="button" />
            </td>
          </tr>
        </table>
	</form>
</div>
</div>

</body>
</html>