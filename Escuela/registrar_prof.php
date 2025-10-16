<?php
include ("conexiones.php");

// se envian los valores de las cajas de texto
$id_prof=$_POST['id_prof'];
$nac_prof=trim($_POST['nac_prof']);
$ci_prof=($_POST['ci_prof']);
$nom_prof=$_POST['nom_prof'];
$tlf_prof=$_POST['tlf_prof'];
$dir_prof=$_POST['dir_prof'];
$retirado=$_POST['retirado'];
$total_buscar=$_POST['total_buscar'];

$button=$_POST['button'];
 //Estructura repetitiva "switch"
 
   $conexion=conectarse_escuela();
 
 switch ($button) {
 
      case "Registrar": //caso insertar
	  
	  //3. instruccion sql
	  
	  $nom_prof=strtoupper($nom_prof);
     $dir_prof=strtoupper($dir_prof);
	 
	 //validar datos
	 if(empty($nac_prof)){
	  ?><script>
      alert('Debe seleccionar una Nacionalidad ');
      </script><?php
	  $button="";
	  break;
	  }
	
	  if(empty($ci_prof)){
	  ?><script>
            alert('El campo Cédula no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}
      if(empty($nom_prof)){
	  ?><script>
            alert('El campo Nombre no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}if(empty($dir_prof)){
	  ?><script>
            alert('El campo direccion no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}
	if(empty($tlf_prof)){
	  ?><script>
            alert('El campo Telefonos no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}
	$consulta_buscar="SELECT * FROM prof WHERE ci_prof='$ci_prof' and nac_prof='$nac_prof'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	 
	 $total_buscar;
      
	  if ($total_buscar==0){
     $sql_registrar="insert into prof(ci_prof,nac_prof,nom_prof,dir_prof,tlf_prof) values 
   ($ci_prof,'$nac_prof','$nom_prof','$dir_prof','$tlf_prof')";
   
	$resultado_registrar=mysql_query($sql_registrar,$conexion)
	or die("Problemas en el select".mysql_error());
    mysql_close($conexion);
    			?>
<script>
            alert('Los datos del Profesor ó Usuario fueron registrados con éxito');
            </script>
            <?php
			$button="";
	  break;
	  }
	  else{
		  ?><script>
            alert('Este Nro. de cedula ya fue registrado...!!!');
            </script>
     <?php
	$button="";
	 break;
		  }
		  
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
	  $consulta_buscar="SELECT * FROM prof WHERE ci_prof='$ci_prof' and nac_prof='$nac_prof'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
	
	  	 $datos_buscar=mysql_fetch_array($resultado_buscar);
		  $retirado=$datos_buscar['retirado'];
		  if ($retirado==0){
		 $id_prof=$datos_buscar['id_prof'];
		 $retirado=$datos_buscar['retirado'];
		 $nac_prof=$datos_buscar['nac_prof'];
		 $nom_prof=$datos_buscar['nom_prof'];
		 $dir_prof=$datos_buscar['dir_prof'];
		 $tlf_prof=$datos_buscar['tlf_prof'];
		  }
		  else{?>
        
        	
<script>
            alert('Este Nro. de Cedula fue eliminado de la Base de Datos, Para Recuperarlo Vaya a la Papelera de Reciclaje...!!!');
            </script>
            <?php
			 $id_prof="";
		    $nom_prof="";
		    $dir_prof="";
		    $tlf_prof="";
			$retirado="";
		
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
		break;
	  
	  case "Actualizar": //caso Actualizar
	  
	  $consulta_buscar="SELECT * FROM prof WHERE id_prof='$id_prof'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
		   $nom_prof=strtoupper($nom_prof);
     $dir_prof=strtoupper($dir_prof);
	    $conexion=conectarse_escuela();
		$consulta="update prof set ci_prof='$ci_prof',
		                   nom_prof='$nom_prof',
	  					   tlf_prof='$tlf_prof',
						   dir_prof='$dir_prof'
						   where id_prof='$id_prof'";
		$resultado= mysql_query($consulta,$conexion);
		$total= mysql_affected_rows($conexion);
		 ?>
        <script>
            alert('Los datos fueron actualizados con exito...!!!');
            </script>
            <?php
		 
		 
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
		break;
		
	  case "Eliminar": // caso borrar
	  
	  //3. se establece la intrucción sql
	  
	  $consulta_buscar="SELECT * FROM prof WHERE id_prof='$id_prof'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
		  
		   if ($retirado==0){
		   $conexion=conectarse_escuela();
		   $consulta="update prof set retirado='1'
						   where id_prof='$id_prof'";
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
	  break;
	 
	  case "Limpiar": // caso limpiar
	  
	  //campos del formulario
	  
	  $ci_prof="";
	  $nom_prof="";
	  $tlf_prof="";
	  $dir_prof="";
	  $nac_prof="";
	  $id_prof="";
	  $retirado="";
	  break;
	  }
	  
	  
	  
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>REGISTRAR PROFESORES</title>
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
</head>

<body>
<center>
 
  

<form id="form1" name="form1" method="post" action="registrar_prof.php">
 
 
    
   <!-- <strong>
    <font style="font-size:14px">
    <center>Registro Representante</center>
    </font>
    </strong>-->
    
    
    <div class="caja" align="center" >
<font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
REGISTRAR PROFESOR O USUARIO
   </font></div>
    
    
    
    
    
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr align="left">
      <td width="97" height="33" bgcolor="#E9E9E9">Nacionalidad:</td>
      <td width="488" bgcolor="#E9E9E9">
        <select name="nac_prof" size="1" id="nac_prof">
        <option value=" "></option>
       
          <option value="V-" <?php if ($nac_prof=='V-') {echo "selected='selected'"; }?>>V-</option>
          <option value="E-" <?php if ($nac_prof=='E-') {echo "selected='selected'"; }?>>E-</option>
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
         
      <td height="36">C&eacute;dula:</td>
      <td>
      <input name="ci_prof" type="text" id="ci_prof" value="<?php echo $ci_prof;?>" maxlength="8" size="20" />
        <input name="id_prof" type="hidden" id="id_rof" value="<?php echo $id_prof;?>" maxlength="8" size="20" />
        <input name="retirado" type="hidden" id="retirado" value="<?php echo $retirado;?>" maxlength="8" size="20" />
        <input name="total_buscar" type="hidden" id="total_buscar" value="<?php echo $total_buscar;?>" maxlength="8" size="20" />
        </td>
    </tr>
    <tr align="left">
      <td height="34" bgcolor="#E9E9E9">Nombre:</td>
      <td bgcolor="#E9E9E9">
      <input name="nom_prof" type="text" id="nom_prof" value="<?php echo $nom_prof;?>" size="50" maxlength="80" /></td>
    </tr>
    <tr align="left">
      <td height="32">Direcci&oacute;n</td>
      <td>
      <input name="dir_prof" type="text" id="dir_prof" value="<?php echo $dir_prof;?>" size="80" maxlength="150" /></td>
    </tr>
    <tr align="left">
      <td height="34" bgcolor="#E9E9E9">Tel&eacute;fonos</td>
      <td bgcolor="#E9E9E9">
      <input name="tlf_prof" type="text" id="tlf_prof" value="<?php echo $tlf_prof;?>" size="50" maxlength="50" /></td>
    </tr>
    <tr>
      <td height="49" colspan="2" align="center">
      <input type="submit" name="button" id="button" value="Registrar" />&nbsp;
    <input type="submit" name="button" id="button" value="Buscar" />&nbsp;
    <input type="submit" name="button" id="button" value="Actualizar" />&nbsp;
    <input type="submit" name="button" id="button" value="Eliminar" />&nbsp;
    <input type="submit" name="button" id="button" value="Limpiar" />&nbsp;</td>
      </tr>
    <tr>
      <td colspan="2" align="center" bgcolor="#E9E9E9"><strong>Nota: Verifique los datos ante de pulsar uno de los botones</strong></strong></td>
    </tr>
    </table>
   
   
</form>

</center>
</body>
</html>
