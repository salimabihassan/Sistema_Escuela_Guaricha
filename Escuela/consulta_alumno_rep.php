<?php
include ("conexiones.php");


// se envian los valores de las cajas de texto
$sec=($_POST['sec']);
$grado=$_POST['grado'];
$tlf_rep=$_POST['tlf_rep'];
$dir_rep=$_POST['dir_rep'];
$ci_rep=$_POST['ci_rep'];
$retirado=$_POST['retirado'];
$formu=$_POST['formu'];
$targe=$_POST['targe'];
$nac=trim($_POST['nac']);
$nac_rep=trim($_POST['nac_rep']);
$total_representantes=$_POST['total_representantes'];
$button=$_POST['button'];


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
 
	  case "Buscar": //caso buscar
	  
	  //validar datos
	 
	
	
	  $conexion=conectarse_escuela();
      $consulta_representantes="SELECT * FROM alumno WHERE ci_rep='$ci_rep' and nac_rep='$nac_rep' and retirado=0 and borrado=0";
      $resultado_representantes=mysql_query($consulta_representantes,$conexion);
      $total_representantes=mysql_num_rows($resultado_representantes);
	  if ($total_representantes<1){
		  
		  
		  
		   ?>
		  <script>
           alert('Este Nº de cedula no esta Registrado, o el representante no tiene representados en el plantel');
          </script>
         <?php }
	 
	
	  
	  	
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
   
  <form id=<"form1" name="form1" method="post" action="consulta_alumno_rep.php">
    
  <div class="caja" align="center" >
  <font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
    CONSULTA DE ALUMNOS POR REPRESENTANTE</font></div>
    
    
    
    
    
    <p>&nbsp;</p>
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr bgcolor="#CCCCCC">
      <td height="33" colspan="3" align="left" bgcolor="#D7D7D7"><strong>INTRODUZCA LA C&Eacute;DULA DEL REPRESENTANTE A CONSULTAR</strong></td>
      </tr>
    <tr>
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
         
      <td width="101" height="36" align="right">C&eacute;dula:</td>
      <td width="192" align="left"><select name="nac_rep" size="1" id="nac_rep">
        <option value=" "></option>
        <option value="V-" <?php if ($nac_rep=='V-') {echo "selected='selected'"; }?>>V-</option>
        <option value="E-" <?php if ($nac_rep=='E-') {echo "selected='selected'"; }?>>E-</option>
      </select>
        <input name="ci_rep" type="text" id="ci_rep" value="<?php echo $ci_rep;?>" maxlength="8" size="20" /></td>
      <td width="286" align="left"><input type="submit" name="button" id="button" value="Buscar" /></td>
      </tr>
    <tr bgcolor="#CCCCCC">
      <td align="right" bgcolor="#D7D7D7">Nombre:</td>
      <?php 
      $consulta_rep="SELECT * FROM rep WHERE ci_rep='$ci_rep'";
      $resultado_rep=mysql_query($consulta_rep,$conexion);
      $datos_rep=mysql_fetch_array($resultado_rep);
      $nom_rep=$datos_rep['nom_rep'];?>
	  <td colspan="2" align="left" bgcolor="#D7D7D7">&nbsp;<?php echo $nom_rep?></td>
      </tr>
    <tr bgcolor="#CCCCCC">
      <td colspan="3" align="center" bgcolor="#D7D7D7"><strong>Nota: Verifique los datos ante de pulsar uno de los botones</strong></td>
    </tr>
    </table>
    <p>
      <?php if ($total_representantes>0){?>
    </p>
    <table width="80%" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr>
      <td height="33" align="center" bgcolor="#F9F9F9"><strong>C&eacute;dula</strong></td>
      <td height="33" colspan="2" align="center" bgcolor="#F9F9F9"><strong>Nombre y Apellidos</strong></td>
      <td height="33" align="center" bgcolor="#F9F9F9"><strong>Sexo</strong></td>
      <td width="50" height="33" align="center" bgcolor="#F9F9F9"><strong>Grado</strong></td>
      <td width="55" align="center" bgcolor="#F9F9F9"><strong>Secci&oacute;n</strong></td>
      <td width="76" align="center" bgcolor="#F9F9F9"><strong> Turno</strong></td>
      <td width="100" align="center" bgcolor="#F9F9F9"><strong>Fecha de Nacimiento</strong></td>
      </tr>
      
	  <?php
	$fila=1; 
	$i=0;
	
	while ($datos_representantes=mysql_fetch_array($resultado_representantes))
	{
		
	$resto=$fila % 2;
	if ($resto==0)  $color ="#FFFFFF";   else    $color ="#CCCCCC"; 
	$fila++;
	$i++;
	
	  
	
	?>
    <tr bgcolor="<?php echo $color; ?>">
      <td width="136" height="36" align="right"><?php 
	  $ci_nac=$datos_representantes['nac_alu'].$datos_representantes['ci_alu'];
	  echo $ci_nac?></td>
      <td colspan="2" align="left">&nbsp;<?php echo $nom_alu=$datos_representantes['nom_alu'];?></td>
      <td width="71" align="center"><?php $sexo1=$datos_representantes['sexo'];
	                        if($sexo1=="M"){$sexo="MASCULINO";}
							else{$sexo="FEMENINO";} 
							echo $sexo;?>
      </td>
      <td align="center"><?php echo $grado=$datos_representantes['grado'];?></td>
      <td align="center"><?php echo $seccion=$datos_representantes['seccion'];?></td>
      <td align="center"><?php $turno1=$datos_representantes['turno'];
	                        if($turno1=="M"){$turno="MAÑANA";}
							else{$turno="TARDE";} 
							echo $turno;?></td>
      <td align="center"><?php $fecha_nac=$datos_representantes['fecha_nac'];
	    $fecha=fentrada($fecha_nac);
             echo $fecha_nac=$fecha;?></td>
      <?php  }?>
    </tr>
    <tr>
      <td height="28" colspan="8" align="center">&nbsp;</td>
      </tr>
    <tr>
      <td colspan="8" align="center"><strong>Nota: Verifique los datos ante de pulsar uno de los botones</strong></strong></td>
    </tr>
    </table>
    <?php }?>
  </form>

</center>
</body>
</html>
