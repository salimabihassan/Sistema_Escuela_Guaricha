<?php
include ("conexiones.php");


// se envian los valores de las cajas de texto
$sec=($_POST['sec']);
$grado=$_POST['grado'];
$tlf_rep=$_POST['tlf_rep'];
$dir_rep=$_POST['dir_rep'];
$ci_rep=$_POST['ci_rep'];
$retirado=$_POST['retirado'];

$nac=trim($_POST['nac']);
$nac_rep=trim($_POST['nac_rep']);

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
   
  <form id="form1" name="form1" method="post" action="consulta_alumno_rep.php">
    <p>&nbsp;</p>
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr bgcolor="#CCCCCC">
      <td height="33" colspan="3" bgcolor="#D7D7D7"><strong>C&Eacute;DULA DEL REPRESENTANTE CONSULTADO</strong></td>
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
      <td width="201"><select name="nac_rep" size="1" id="nac_rep">
        <option value=" "></option>
        <option value="V-" <?php if ($nac_rep=='V-') {echo "selected='selected'"; }?>>V-</option>
        <option value="E-" <?php if ($nac_rep=='E-') {echo "selected='selected'"; }?>>E-</option>
      </select>
        <input name="ci_rep" type="text" id="ci_rep" value="<?php echo $ci_rep;?>" size="20" maxlength="8" readonly="readonly" /></td>
      <td width="277">&nbsp;</td>
      </tr>
    <tr bgcolor="#CCCCCC">
      <td colspan="3" align="left" bgcolor="#D7D7D7">&nbsp;&nbsp;Nombre:&nbsp;<?php echo $nom_rep?></td>
      <?php 
      $consulta_rep="SELECT * FROM rep WHERE ci_rep='$ci_rep'";
      $resultado_rep=mysql_query($consulta_rep,$conexion);
      $datos_rep=mysql_fetch_array($resultado_rep);
      $nom_rep=$datos_rep['nom_rep'];?>
    </tr>
    </table>
    <p>
      <?php if ($total_representantes>0){?>
    </p>
    <table width="80%" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr>
      <td height="33" align="center" bgcolor="#F9F9F9">C&eacute;dula</td>
      <td height="33" align="center" bgcolor="#F9F9F9">Nombre y Apellidos</td>
      <td height="33" align="center" bgcolor="#F9F9F9">Sexo</td>
      <td width="56" height="33" align="center" bgcolor="#F9F9F9">Grado</td>
      <td width="74" align="center" bgcolor="#F9F9F9">Secci&oacute;n</td>
      <td width="60" align="center" bgcolor="#F9F9F9"> Turno</td>
      <td width="77" align="center" bgcolor="#F9F9F9">Fecha de Nacimiento</td>
      </tr>
      
	  <?php
	$fila=1; 
	$i=0;
	if ($_POST['button']=='Buscar'){
	while ($datos_representantes=mysql_fetch_array($resultado_representantes))
	{
		
	$resto=$fila % 2;
	if ($resto==0)  $color ="#FFFFFF";   else    $color ="#CCCCCC"; 
	$fila++;
	$i++;
	
	  
	
	?>
    <tr bgcolor="<?php echo $color; ?>">
      <td width="138" height="36" align="right"><?php 
	  $ci_nac=$datos_representantes['nac_alu'].$datos_representantes['ci_alu'];
	  echo $ci_nac?></td>
      <td width="510">&nbsp;<?php echo $nom_alu=$datos_representantes['nom_alu'];?></td>
      <td width="92" align="center"><?php $sexo1=$datos_representantes['sexo'];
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
      <?php } }?>
    </tr>
    <tr>
      <td colspan="7" align="center">&nbsp;</td>
    </tr>
    </table>
    <?php }?>
  </form>

</center>
</body>
</html>
