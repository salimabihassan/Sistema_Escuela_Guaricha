<?php
include ("conexiones.php");
// se envian los valores de las cajas de texto

$ci_alu=$_POST['ci_alu'];
$nac_alu=trim($_POST['nac_alu']);
$ci_rep=$_POST['ci_rep'];
$nac=trim($_POST['nac']);
$nom_alu=$_POST['nom_alu'];
$datos_buscar_rep=$_POST['datos_buscar_rep'];
$total_consultar=$_POST['total_consultar'];
$fechamysql=trim($_POST['fechamysql']);

$id_alu=$_POST['id_alu'];
$existe=$_POST['existe'];
$total_buscar=$_POST['total_buscar'];
$observacion=$_POST['observacion'];
$button=$_POST['button'];
$borrado=$_POST['borrado'];
$fecha_ret=$_POST['fecha_ret'];
$fecha_ret=date("d/m/Y");
$periodo=$_POST['periodo'];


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
 
      case "Registrar": //caso insertar
	  
	  
	 //validar datos
	 if(empty($ci_alu)){
	  ?><script>
      alert('Debe escribir el Nro de cedula del estudiante');
      </script><?php
	  $button="";
	  break;
	  }
	
	  if(empty($nom_alu)){
	  ?><script>
      alert('Debe escribir el nombre del alumno');
      </script><?php
	  $button="";
	  break;
	  }
	 if(empty($observacion)){
	  ?><script>
      alert('Debe escribir una observación, para poder llevar un registro de los eventos');
      </script><?php
	  $button="";
	  break;
	  }
	  
	  
	  
	 $consulta_consultar="SELECT * FROM alumno WHERE ci_alu='$ci_alu' and nac_alu='$nac_alu'";
	  
	  $resultado_consultar=mysql_query($consulta_consultar,$conexion);
	  $total_consultar=mysql_num_rows($resultado_consultar);
	  if ($total_consultar>0){
	 
	
	 $observacion=strtoupper($observacion);
	  
	   
    	$fecha_ret =cambiaf_a_mysql($fecha_ret);
		
$consulta_insertar="insert into retiro (ci_alu,nac_alu,periodo_escolar,fecha_ret,observacion) values 
                              ('$ci_alu','$nac_alu','$periodo','$fecha_ret','$observacion')";
							   
								   
                        
	  $resultado_insertar=mysql_query($consulta_insertar,$conexion);
	  $total_insertar=mysql_affected_rows ($conexion);
	  
	 if ($total_insertar>0){
		 $datos_buscar_rep=mysql_fetch_array($resultado_consultar);
		$nac=$datos_buscar_rep['nac_rep'];
		$ci_rep=$datos_buscar_rep['ci_rep'];
		    $total_insertar;
			
			$consulta_consultar_rep="SELECT * FROM alumno WHERE ci_rep='$ci_rep' and nac_rep='$nac' and retirado=0 and borrado=0" ;
	    $resultado_consultar_rep=mysql_query($consulta_consultar_rep,$conexion);
	  $total_consultar_rep=mysql_num_rows($resultado_consultar_rep);
	  if ($total_consultar_rep<2){
		
		
		$conexion=conectarse_escuela();
		    $consulta_act_rep="update rep set activo=0
			    	   where ci_rep='$ci_rep' and nac='$nac'";
		$resultado_rep= mysql_query($consulta_act_rep,$conexion);
		
		
	  }
			
		     
	      $conexion=conectarse_escuela();
		  $consulta="update alumno set retirado=1
						   where id_alu='$id_alu'";
		$resultado= mysql_query($consulta,$conexion);
		$total= mysql_affected_rows($conexion);
		
		
		
	  }
									  
									  
									  
									  
									  
									  
mysql_close($conexion);
			?>
<script>
            alert('El alumno fue retirado con exito');
            </script>
            <?php
	}
	 
	  break;
	  
	  
	  
	  
	  
	  
	  case "Buscar": //caso buscar
	  
	  //validar datos
	 
			
	 if(empty($ci_alu)){
			?>
	<script>
          alert('Debe Escribir la Cedula del Alumno y la nacionalidad si tiene cédula...');
            </script>
            <?php
			$button="";
		  break;
			}
		 ///////////////
	  
	  //3. se establece la intrucción sql
	  $consulta_buscar="SELECT * FROM alumno WHERE ci_alu='$ci_alu' and nac_alu='$nac_alu'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
		  	 $datos_buscar=mysql_fetch_array($resultado_buscar);
			  $borrado=$datos_buscar['borrado'];
			  $retirado=$datos_buscar['retirado'];
		  if ($borrado==0){
			  if ($retirado==0){
			 $nac_alu=$datos_buscar['nac_alu'];
		     $nom_alu=$datos_buscar['nom_alu'];
			 $periodo=$datos_buscar['periodo'];
			 $id_alu=$datos_buscar['id_alu'];		
			 
			 }else{?>
             <script>
             alert('Este Nro. de Cedula fue retirado del Planteal...!!!');
             </script>
            <?php
			
		    $nom_alu="";
			$total_buscar=0;
		    }
		    break;
	       }else{?>
        
        	
            <script>
            alert('Este Nro. de Cedula fue eliminado de la Base de Datos, Para Recuperarlo Vaya a la Papelera de Reciclaje...!!!');
            </script>
            <?php
			
		    $nom_alu="";
			$total_buscar=0;
		  }
		  break;
	 }
		else{
	    $nom_alu="";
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
$periodo="";
$observacion="";
$total_buscar=0;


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


  

<form id="form1" name="form1" method="post" action="registrar_retiro_alumnos.php">
 
 
    
   <!-- <strong>
    <font style="font-size:14px">
    <center>Registro Representante</center>
    </font>
    </strong>-->
    
    
    <div class="caja" align="center" >
<font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
REGISTRAR RETIRO DEL ALUMNO
   </font>
</div>
    
    
    
    
    
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr align="left">
      <td height="26" colspan="3" bgcolor="#E9E9E9"><strong>INTRODUZCA LOS DATOS DEL ALUMNO: </strong></td>
      <td width="174" bgcolor="#E9E9E9">Fecha:<?php echo $fecha_ret;?><input name="fecha_ret" type="hidden" id="fecha_ret" value="<?php echo $fecha_ret;?>" maxlength="150" size="20" /></td>
      </tr>
    <tr align="left">
      <td width="174" height="16" bgcolor="#FFFFFF">Nacionalidad:</td>
      <td width="229" bgcolor="#FFFFFF"><select name="nac_alu" size="1" id="nac_alu">
        <option value=" "></option>
        <option value="V-" <?php if ($nac_alu=='V-') {echo "selected='selected'"; }?>>V-</option>
        <option value="E-" <?php if ($nac_alu=='E-') {echo "selected='selected'"; }?>>E-</option>
      </select></td>
      <td colspan="2" bgcolor="#FFFFFF">&nbsp;</td>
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
         
      <td height="6" bgcolor="#E9E9E9">C&eacute;dula:</td>
      <td height="6" bgcolor="#E9E9E9"><input name="ci_alu" type="text" id="ci_alu" value="<?php echo $ci_alu;?>" onKeyUp="return ValNumero(this);" maxlength="14" size="20" />
        <input type="submit" name="button" id="button" value="Buscar" /></td>
      <td colspan="2" bgcolor="#E9E9E9"><?php if ($total_buscar>0){ ?>
        <strong>
        <input name="id_alu" type="hidden" id="id_alu" value="<?php echo $id_alu;?>" maxlength="8" size="20" />
        </strong></td>
    </tr>
    <tr align="left">
      <td height="3">Nombre:</td>
      <td height="3" colspan="3"><strong><?php echo $nom_alu;?><input name="nom_alu" type="hidden" id="nom_alu" value="<?php echo $nom_alu;?>" maxlength="8" size="20" /></strong></td>
      </tr>
    <tr align="left">
      <td height="3" bgcolor="#E9E9E9">Periodo Escolar Cursante:</td>
      <td height="3" colspan="3" bgcolor="#E9E9E9"><strong><?php echo $periodo;?><input name="periodo" type="hidden" id="periodo" value="<?php echo $periodo;?>" maxlength="8" size="20" /></strong></td>
      </tr>
    
    </table>
    <p>&nbsp;</p>
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
      <tr>
      <td height="29" colspan="3" align="center" bgcolor="#E9E9E9"><strong>OBSERVACI&Oacute;N &Oacute; MOTIVOS DEL RETIRO DEL ALUMNO DEL PLANTEL:
        <input name="total_buscar" type="hidden" id="total_buscar" value="<?php echo $total_buscar;?>" maxlength="8" size="20" />
        <input name="borrado" type="hidden" id="borrado" value="<?php echo $borrado;?>" maxlength="8" size="20" />
      </strong></td>
      </tr>
    <tr>
      <td colspan="3" bgcolor="#F9F9F9"><label for="observacion"></label>
        <textarea name="observacion" cols="100" rows="7" id="observacion"><?php echo $observacion;?></textarea></td>
    </tr>
    <tr>
      <td width="183" height="30" align="center" bgcolor="#E9E9E9">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td width="230" height="30" align="center" bgcolor="#E9E9E9">
      <input type="submit" name="button" id="button" value="Registrar" />
      </td>
      <td width="192" height="30" align="right" bgcolor="#E9E9E9"><input type="submit" name="button" id="button" value="Limpiar" /></td>
    </tr>
    <tr>
      <td colspan="3" align="center"><strong>Nota: Verifique los datos ante de pulsar uno de los botones</strong></strong></td>
    </tr>
  </table>

    
    
  </form>  
    
    
       
  <?php } ?>


</center>
</body>
</html>
