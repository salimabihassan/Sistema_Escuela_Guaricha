<?php
include ("conexiones.php");

// se envian los valores de las cajas de texto
$ci_rep=($_POST['ci_rep']);
$nom_rep=$_POST['nom_rep'];
$tlf_rep=$_POST['tlf_rep'];
$dir_rep=$_POST['dir_rep'];
$id_rep=$_POST['id_rep'];
$retirado=$_POST['retirado'];

$nac=trim($_POST['nac']);


$button=$_POST['button'];
 //Estructura repetitiva "switch"
 
   $conexion=conectarse_escuela();
 
 switch ($button) {
 
      case "Registrar": //caso insertar
	  
	  //3. instruccion sql
	  
	  $nom_rep=strtoupper($nom_rep);
     $dir_rep=strtoupper($dir_rep);
	 
	 //validar datos
	 if(empty($nac)){
	  ?><script>
      alert('Debe seleccionar una Nacionalidad ');
      </script><?php
	  $button="";
	  break;
	  }
	
	  if(empty($ci_rep)){
	  ?><script>
            alert('El campo Cedula no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}
      if(empty($nom_rep)){
	  ?><script>
            alert('El campo Nombre no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}if(empty($dir_rep)){
	  ?><script>
            alert('El campo direccion no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}
	if(empty($tlf_rep)){
	  ?><script>
            alert('El campo Telefonos no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}
	$consulta_buscar="SELECT * FROM rep WHERE ci_rep='$ci_rep' and nac='$nac'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar==0){
     
     $sql_registrar="insert into rep(ci_rep,nom_rep,dir_rep,tlf_rep,nac) values 
   ($ci_rep,'$nom_rep','$dir_rep','$tlf_rep','$nac')";
   
	$resultado_registrar=mysql_query($sql_registrar,$conexion)
	or die("Problemas en el select".mysql_error());
    mysql_close($conexion);
    			?>
<script>
            alert('El Representante fue almacenado con exito');
            </script>
            <?php
			$button="";
	  break;
	  }
	  else{
		  ?><script>
            alert('Este Nro de cedula ya fue registrado...!!!');
            </script>
     <?php
	$button="";
	 break;
		  }
		  
	  case "Buscar": //caso buscar
	  
	  //validar datos
	 
	 
	 if(empty($nac)){
			?>
<script>
            alert('Debe seleccionar una Nacionalidad ');
            </script>
            <?php
			$button="";
		  break;
			}
			
			
	 if(empty($ci_rep)){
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
	  $consulta_buscar="SELECT * FROM rep WHERE ci_rep='$ci_rep' and nac='$nac'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
	
	  	 $datos_buscar=mysql_fetch_array($resultado_buscar);
		  $retirado=$datos_buscar['retirado'];
		  if ($retirado==0){
		 $id_rep=$datos_buscar['id'];
		 $retirado=$datos_buscar['retirado'];
		 $nac=$datos_buscar['nac'];
		 $nom_rep=$datos_buscar['nom_rep'];
		 $dir_rep=$datos_buscar['dir_rep'];
		 $tlf_rep=$datos_buscar['tlf_rep'];
		  }
		  else{?>
        
        	
<script>
            alert('Este Nro. de Cedula fue eliminado de la Base de Datos, Para Recuperarlo Vaya a la Papelera de Reciclaje...!!!');
            </script>
            <?php
			 $id_rep="";
		    $nom_rep="";
		    $dir_rep="";
		    $tlf_rep="";
			$retirado="";
		
			  }
			  break;
		 
		 }
		else{
			
			 $id_rep="";
		    $nom_rep="";
		    $dir_rep="";
		    $tlf_rep="";
			
		?>
        
        	
<script>
            alert('Cedula No Registrada...!!!');
            </script>
            <?php
		}
		break;
	  
	  case "Actualizar": //caso Actualizar
	  
	  $consulta_buscar="SELECT * FROM rep WHERE id='$id_rep'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
		   $nom_rep=strtoupper($nom_rep);
     $dir_rep=strtoupper($dir_rep);
	    $conexion=conectarse_escuela();
		$consulta="update rep set ci_rep='$ci_rep',
		                   nom_rep='$nom_rep',
	  					   tlf_rep='$tlf_rep',
						   dir_rep='$dir_rep'
						   where id='$id_rep'";
		$resultado= mysql_query($consulta,$conexion);
		$total= mysql_affected_rows($conexion);
		 ?>
        <script>
            alert('Los datos fueron actualizados con exito...!!!');
            </script>
            <?php
		 
		 
		 }
		else{
			
			 $id_rep="";
		    $nom_rep="";
		    $dir_rep="";
		    $tlf_rep="";
			
		?>
        <script>
            alert('Cedula No Registrada...!!!');
            </script>
            <?php
		}
		break;
		
	  case "Eliminar": // caso borrar
	  
	  //3. se establece la intrucción sql
	  
	  $consulta_buscar="SELECT * FROM rep WHERE id='$id_rep'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
		  
		   if ($retirado==0){
		   $conexion=conectarse_escuela();
		   $consulta="update rep set retirado='1'
						   where id='$id_rep'";
		   $resultado= mysql_query($consulta,$conexion);
		   $total= mysql_affected_rows($conexion);
		   ?>
           <script>
            alert('El representante fue retirado con exito...!!!');
            </script>
            <?php
		   }
		   else{ ?><script>
            alert('El representante fue retirado...!!!');
            </script>
            <?php
		   }
		 }
		else{
			
			 $id_rep="";
		    $nom_rep="";
		    $dir_rep="";
		    $tlf_rep="";
			
		?>
        <script>
            alert('Cedula No Registrada...!!!');
            </script>
            <?php
		}
	  break;
	 
	  case "Limpiar": // caso limpiar
	  
	  //campos del formulario
	  
	  $ci_rep="";
	  $nom_rep="";
	  $tlf_rep="";
	  $dir_rep="";
	  $nac="";
	  $id_rep="";
	  $retirado="";
	  break;
	  }
	  
 
	  
	  
?>




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>REGISTRAR REPRESENTANTES</title>
<style type="text/css">
#apDiv1 {
	position:absolute;
	width:956px;
	height:302px;
	z-index:1;
	left: 169px;
	top: 180px;
}
#apDiv2 {
	position:absolute;
	width:116px;
	height:47px;
	z-index:2;
	left: 201px;
	top: 182px;
}
body,td,th {
	font-family: Verdana, Geneva, sans-serif;
	font-size: 12px;
}
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
a:link {
	text-decoration: none;
}
a:visited {
	text-decoration: none;
}
a:hover {
	text-decoration: none;
}
a:active {
	text-decoration: none;
}

.sombra{ 
		text-shadow: 0.05em 0.05em 0.03em  #000;
	}
	
.caja { 
    -webkit-box-shadow: 5px 5px 5px rgba(0,0,0,.5);
    -moz-box-shadow: 5px 5px 4px rgba(0,0,0,.5);
    box-shadow: 5px 5px 5px rgba(0,0,0,.5);
    padding: 5px;
    background:#F3F3F3 ;
	margin:5px;
	width:1024px;
		
}	



</style>

<script type="text/javascript">
<!--
function confirmation() {
	var respuesta= confirm("Confirma Eliminar...!!!")
	if (answer){
		alert("Bye bye!")
		window.location = "http://www.google.com/";
	}
	
}
//-->
</script>


</head>

<body>
<center>
 
  <form id="form1" name="form1" method="post" action="registrar_representantes.php">
  <div class="caja" align="center" >
  <font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
    REGISTRAR REPRESENTANTES 
    </font>
</div>
    
    
    
    
    
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr align="left">
      <td width="97" height="33" bgcolor="#E9E9E9">Nacionalidad:</td>
      <td width="488" bgcolor="#E9E9E9">
        <select name="nac" size="1" id="nac">
        <option value=" "></option>
       
          <option value="V-" <?php if ($nac=='V-') {echo "selected='selected'"; }?>>V-</option>
          <option value="E-" <?php if ($nac=='E-') {echo "selected='selected'"; }?>>E-</option>
      </select>  
      </td>
    </tr>
    <tr align="left">
    <script language="javascript" type="text/javascript">
	function Solo_Numerico(variable){
		Numer=parseInt(variable);
		if (isNaN(Numer)){
			return "";
			}
			 return Numer;
			 }
			 function ValNumero(Control){
		 Control.value=Solo_Numerico(Control.value);
		 }
         </script>
         
      <td height="36" bgcolor="#FFFFFF">C&eacute;dula:</td>
      <td bgcolor="#FFFFFF">
      <input name="ci_rep" type="text" id="ci_rep" value="<?php echo $ci_rep;?>" maxlength="8" size="20" />
        <input name="id_rep" type="hidden" id="id_rep" value="<?php echo $id_rep;?>" maxlength="8" size="20" />
        <input name="retirado" type="hidden" id="retirado" value="<?php echo $retirado;?>" maxlength="8" size="20" /></td>
    </tr>
    <tr align="left">
      <td height="34" bgcolor="#E9E9E9">Nombre:</td>
      <td bgcolor="#E9E9E9">
      <input name="nom_rep" type="text" id="nom_rep" value="<?php echo $nom_rep;?>" size="50" maxlength="80" /></td>
    </tr>
    <tr align="left">
      <td height="32" bgcolor="#FFFFFF">Direcci&oacute;n</td>
      <td bgcolor="#FFFFFF">
      <input name="dir_rep" type="text" id="dir_rep" value="<?php echo $dir_rep;?>" size="80" maxlength="150" /></td>
    </tr>
    <tr align="left">
      <td height="34" bgcolor="#E9E9E9">Tel&eacute;fonos</td>
      <td bgcolor="#E9E9E9">
      <input name="tlf_rep" type="text" id="tlf_rep" value="<?php echo $tlf_rep;?>" size="50" maxlength="50" /></td>
    </tr>
    <tr>
      <td height="49" colspan="2" align="center" bgcolor="#FFFFFF">
      <input type="submit" name="button" id="button" value="Registrar" />&nbsp;
    <input type="submit" name="button" id="button" value="Buscar" />&nbsp;
    <input type="submit" name="button" id="button" value="Actualizar" />&nbsp;
    <input type="submit" name="button" id="button" value="Eliminar" />&nbsp;
    <input type="submit" name="button" id="button" value="Limpiar" /></td>
      </tr>
    <tr>
      <td colspan="2" align="center" bgcolor="#E9E9E9"><strong>Nota: Verifique los datos ante de pulsar uno de los botones</strong></strong></td>
    </tr>
    </table>
   
   
</form>

</center>
</body>
</html>
