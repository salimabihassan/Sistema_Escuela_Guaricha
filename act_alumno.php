<?php
include ("conexiones.php");
// se envian los valores de las cajas de texto
$ci_rep=($_POST['ci_rep']);
$nom_rep=$_POST['nom_rep'];
$nac_rep=trim($_POST['nac_rep']);
$ci_alu=$_POST['ci_alu'];
$nac_alu=trim($_POST['nac_alu']);
$nom_alu=$_POST['nom_alu'];
$fecha_nac=$_POST['fecha_nac'];
$fechamysql=trim($_POST['fechamysql']);
$edad=$_POST['edad'];
$lugar_nac=$_POST['lugar_nac'];
$dir_alu=$_POST['dir_alu'];
$sexo=$_POST['sexo'];
$id_alu=$_POST['id_alu'];
$existe=$_POST['existe'];
$total_buscar=$_POST['total_buscar'];
$total_buscar;
$button=$_POST['button'];
$borrado=$_POST['borrado'];




//Donde fentrada es:
function fentrada($cambio){
        $uno=substr($cambio, 0, 4);
        $dos=substr($cambio, 5, 2);
        $tres=substr($cambio, 8, 2);
        $resul = ($tres."/".$dos."/".$uno);
        return $resul;
    }  





 //Estructura repetitiva "switch"
 
  $conexion=conectarse_escuela();
 
 switch ($button) {
 
 		
		case "Consultar": //caso buscar
	  
	  //validar datos
	  	
	 if(empty($ci_alu)){
			?>
	<script>
          alert('Debe escribir la Cedula del alumno, este campo no puede estar vacio...');
            </script>
            <?php
			$button="";
		  break;
			}
		 ///////////////
	  
	  //3. se establece la intrucción sql
	  if (!empty($nac_alu))
	  {
		  $consulta_consultar="SELECT * FROM alumno WHERE ci_alu='$ci_alu' and nac_alu='$nac_alu'";
	  }else{
		  $consulta_consultar="SELECT * FROM alumno WHERE ci_alu='$ci_alu'";
	  }
	  $resultado_consultar=mysql_query($consulta_consultar,$conexion);
	  $total_consultar=mysql_num_rows($resultado_consultar);
	  if ($total_consultar>0){
		  
		  	 $datos_consultar=mysql_fetch_array($resultado_consultar);
			 $borrado=$datos_consultar['borrado'];
		  if ($borrado==0){
			 $nac_alu=$datos_consultar['nac_alu'];
		     $nom_alu=$datos_consultar['nom_alu'];
			 $fecha_nac2=$datos_consultar['fecha_nac'];
			 $fecha=fentrada($fecha_nac2);
             $fecha_nac=$fecha;
			 $edad=edad($fecha_nac2);
			 $lugar_nac=$datos_consultar['lugar_nac'];
		     $dir_alu=$datos_consultar['dir_alu'];
			 $sexo=$datos_consultar['sexo'];
			 $id_alu=$datos_consultar['id_alu'];
			 $borrado=$datos_consultar['borrado'];
			 break;
		  }
		  else{ ?>
            <script>
            alert('Esta Cedula del Alumno fue eliminado de la Base de Datos, Para Recuperarlo Vaya a la Papelera de Reciclaje...!!!');
            </script>
            
            <?php 
			
			$nac_alu="";
			$nom_alu="";
			$fecha_nac="";
			$edad="";
			$lugar_nac="";
			$dir_alu="";
			$sexo="";
			$id_alu="";
			$existe="";
			
			
			$button="";
		
			break;}
		}else{
				   ?>
           <script>
            alert('Este Nº de cedula no esta registrado en el sistema...!!!');
            </script>
            <?php
	     break;
	        
		}
		
		case "Eliminar": // caso borrar
	  
	  //3. se establece la intrucción sql
	  
	  $consulta_buscar="SELECT * FROM alumno WHERE id_alu='$id_alu'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
		   $borrado;
		   if ($borrado==0){
		   $conexion=conectarse_escuela();
		   $consulta="update alumno set borrado='1'
						   where id_alu='$id_alu'";
		   $resultado= mysql_query($consulta,$conexion);
		   $total= mysql_affected_rows($conexion);
		   ?>
           <script>
            alert('El Alumno fue eliminado con exito...!!!');
            </script>
            <?php
		   }
		   else{ ?><script>
            alert('El Alumno ya se habia Eliminado...!!!');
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
			$button="";
		}
	  break;
	  
	  
	  
	  
	  case "Actualizar": //caso Actualizar
	  
	  $consulta_consultar="SELECT * FROM alumno WHERE id_alu='$id_alu'";
	  $resultado_consultar=mysql_query($consulta_consultar,$conexion);
	  $total_consultar=mysql_num_rows($resultado_consultar);
	  
	  if ($total_consultar>0){
		     $total_consultar;
		     $nom_alu=strtoupper($nom_alu);
             $lugar_nac=strtoupper($lugar_nac);
	         $dir_alu=strtoupper($dir_alu);
	       $fechamysql = implode( '-', array_reverse( explode( '/', $fecha_nac ) ) ) ;
		   fechamysql.$fechamysql;
	       $conexion=conectarse_escuela();
		   $consulta="update alumno set ci_alu='$ci_alu',
		                   nac_alu='$nac_alu', 
		                   nom_alu='$nom_alu',
	  					   fecha_nac='$fechamysql',
						   edad='$edad',
						   lugar_nac='$lugar_nac',
						   dir_alu='$dir_alu',
						   sexo='$sexo'
						   where id_alu='$id_alu'";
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
		
		case "Limpiar": //caso limpiar
		

$ci_alu="";
$nac_alu="";
$nom_alu="";
$fecha_nac="";
$edad="";
$lugar_nac="";
$dir_alu="";
$sexo="";
$id_alu="";


$button="";
		
		break;
		
	  }
	  
	  
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>REGISTRAR ALUMNOS</title>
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
 
  

<form id="form1" name="form1" method="post" action="act_alumno.php">
 
 
    
   <!-- <strong>
    <font style="font-size:14px">
    <center>Registro Representante</center>
    </font>
    </strong>-->
    
    
    <div class="caja" align="center" >
<font class="sombra" color="#000" face="Arial Black, Gadget, sans-serif" size="5">
REGISTRAR ALUMNOS 
   </font></div>
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
      <tr>
      <td height="29" colspan="3" align="center"><strong>DATOS DEL ALUMNO</strong></td>
      </tr>
    <tr>
      <td width="98" height="16" align="left" bgcolor="#F9F9F9">C&eacute;dula:</td>
      <td colspan="2" align="left" bgcolor="#F9F9F9"><select name="nac_alu" size="1" id="nac_alu">
        <option value=" "></option>
        <option value="V-" <?php if ($nac_alu=='V-') {echo "selected='selected'"; }?>>V-</option>
        <option value="E-" <?php if ($nac_alu=='E-') {echo "selected='selected'"; }?>>E-</option>
      </select>
        <input name="ci_alu" type="text" id="ci_alu" value="<?php echo $ci_alu;?>"onkeyUp="return ValNumero(this);" maxlength="13" size="20" />
      <input type="submit" name="button" id="button" value="Consultar" />
      <input name="id_alu" type="hidden" id="id_alu" value="<?php echo $id_alu;?>" maxlength="11" size="20" /><input name="total_buscar" type="hidden" id="total_buscar" value="<?php echo $total_buscar;?>" maxlength="8" size="20" /><input name="borrado" type="hidden" id="borrado" value="<?php echo $borrado;?>" maxlength="8" size="20" /></td>
      
    </tr>
    <tr bgcolor="#E9E9E9">
      <td height="16" align="left">Nombre:</td>
      <td colspan="2" align="left"><input name="nom_alu" type="text" id="nom_alu" value="<?php echo $nom_alu;?>" size="50" maxlength="80" /></td>
    </tr>
    <tr>
      <td height="32" align="left">Fecha de Nacimiento:</td>
      <td width="124" align="left"><input name="fecha_nac" type="text" id="fecha_nac" value="<?php echo $fecha_nac;?>"maxlength="10" size="20" /></td>
      <td width="351" align="left">Dia-Mes-A&ntilde;o Ej.:11/04/2002</td>
    </tr>
    <tr bgcolor="#E9E9E9">
      <td height="34" align="left">Edad:</td>
      <td colspan="2" align="left"><input name="edad" type="text" id="edad" value="<?php echo $edad;?>" onKeyUp="return ValNumero(this);" maxlength="8" size="20" /></td>
    </tr>
    <tr>
      <td height="32" align="left">Lugar de Nacimiento:</td>
      <td colspan="2" align="left"><input name="lugar_nac" type="text" id="lugar_nac" value="<?php echo $lugar_nac;?>" maxlength="50" size="50" /> </td>
      </tr>
    <tr bgcolor="#E9E9E9">
      <td height="34" align="left">Direcci&oacute;n:</td>
      <td colspan="2" align="left"><input name="dir_alu" type="text" id="dir_alu" value="<?php echo $dir_alu;?>" maxlength="150" size="80" /></td>
    </tr>
    <tr>
      <td height="32" align="left">Sexo:</td>
      <td colspan="2" align="left"><label for="sexo"></label>
        <select name="sexo" size="1" id="sexo">
           <option value="">         </option>
          <option value="M" <?php if ($sexo=='M') {echo "selected='selected'"; }?>>Masculino</option>
          <option value="F"<?php if ($sexo=='F') {echo "selected='selected'"; }?>>Femenino</option>
      </select></td>
    </tr>
    <tr>
      <td height="49" colspan="3" align="center">&nbsp;
      <input type="submit" name="button" id="button" value="Actualizar" />&nbsp;
    <input type="submit" name="button" id="button" value="Eliminar" />&nbsp;
    <input type="submit" name="button" id="button" value="Limpiar" />&nbsp;</td>
      </tr>
    <tr>
      <td colspan="3" align="center"><strong>Nota: Verifique los datos ante de pulsar uno de los botones</strong></strong></td>
    </tr>
  </table>

    
    
  </form>  
    
    
       
 


</center>
</body>
</html>
