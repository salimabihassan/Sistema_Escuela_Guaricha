<?php
include ("conexiones.php");

$conexion=conectarse_escuela();
$consulta_representantes="SELECT * FROM rep WHERE retirado=0 and activo=1 order by ci_rep asc";
$resultado_representantes=mysql_query($consulta_representantes,$conexion);
$total_representantes=mysql_num_rows($resultado_representantes);
	
	 
	  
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



#apDiv3 {
	position:absolute;
	width:116px;
	height:141px;
	z-index:1;
	left: 205px;
	top: 32px;
}
#apDiv4 {
	position:absolute;
	width:44px;
	height:143px;
	z-index:2;
	left: 853px;
	top: 32px;
}
</style>
</head>

<body>
<center>
 
  

<form id="form1" name="form1" method="post"  target="_blank" action="censo_rep_imprimir.php">
 
 
    
   <p>           <!-- <strong>
    <font style="font-size:14px">
    <center>Registro Representante</center>
    </font>
    </strong>--></p>
    <div class="caja" align="center" >
<font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
CENSO DE REPRESENTANTES</font></div>
   <p>&nbsp;</p>
   <table width="1052" border="0" align="center" cellpadding="2" cellspacing="2">
     <tr>
      <td width="22" height="26" align="center" valign="middle" bgcolor="#F9F9F9">N&ordm;</td>
      <td width="25" align="center" valign="middle" bgcolor="#F9F9F9">&nbsp;</td>
      <td width="91" align="center" valign="middle" bgcolor="#F9F9F9">C&eacute;dula</td>
      <td width="498" align="center" valign="middle" bgcolor="#F9F9F9">Nombre y Apellidos del Representante</td>
      <td width="47" align="center" valign="middle" bgcolor="#F9F9F9">1&ordm;</td>
      <td width="44" align="center" valign="middle" bgcolor="#F9F9F9">2&ordm;</td>
      <td width="47" align="center" valign="middle" bgcolor="#F9F9F9">3&ordm;</td>
      <td width="47" align="center" valign="middle" bgcolor="#F9F9F9">4&ordm;</td>
      <td width="49" align="center" valign="middle" bgcolor="#F9F9F9">5&ordm;</td>
      <td width="43" align="center" valign="middle" bgcolor="#F9F9F9">6&ordm;</td>
      <td width="71" height="26" align="center" valign="middle" bgcolor="#F9F9F9">Total</td>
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

      <td align="center" ><?php echo $i;?></td>
      <td align="center"><?php echo $nac=$datos_representantes['nac'];?></td>
      <td align="right"><?php echo $ci_rep=$datos_representantes['ci_rep'];?>&nbsp;</td>
      <td align="left">&nbsp;<?php echo $datos_representantes['nom_rep'];?></td>

      <td align="center">
	  
	  <?php
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='1' and turno='M'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_man1=mysql_num_rows($resultado_representados);
	
	if($total_rep_man1>0){ echo $total_rep_man1."M"."  ";}
	  
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='1' and turno='T'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_tarde1=mysql_num_rows($resultado_representados);
	
	if($total_rep_tarde1>0){ echo $total_rep_tarde1."T";} 
	  
	  ?>
      
      </td>
      <td align="center">
	   <?php
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='2' and turno='M'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_man2=mysql_num_rows($resultado_representados);
	
	if($total_rep_man2>0){ echo $total_rep_man2."M"."  ";}
	  
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='2' and turno='T'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_tarde2=mysql_num_rows($resultado_representados);
	
	if($total_rep_tarde2>0){ echo $total_rep_tarde2."T";} 
	  
	  ?>
      
      </td>
      <td align="center">
	   <?php
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='3' and turno='M'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_man3=mysql_num_rows($resultado_representados);
	
	if($total_rep_man3>0){ echo $total_rep_man3."M"."  ";}
	  
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='3' and turno='T'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_tarde3=mysql_num_rows($resultado_representados);
	
	if($total_rep_tarde3>0){ echo $total_rep_tarde3."T";} 
	  
	  ?>
      </td>
      <td align="center">
	   <?php
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='4' and turno='M'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_man4=mysql_num_rows($resultado_representados);
	
	if($total_rep_man4>0){ echo $total_rep_man4."M"."  ";}
	  
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='4' and turno='T'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_tarde4=mysql_num_rows($resultado_representados);
	
	if($total_rep_tarde4>0){ echo $total_rep_tarde4."T";} 
	  
	  ?>
      </td>
      <td align="center">
	   <?php
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='5' and turno='M'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_man5=mysql_num_rows($resultado_representados);
	
	if($total_rep_man5>0){ echo $total_rep_man5."M"."  ";}
	  
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='5' and turno='T'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_tarde5=mysql_num_rows($resultado_representados);
	
	if($total_rep_tarde5>0){ echo $total_rep_tarde5."T";} 
	  
	  ?>
      
      </td>
      <td align="center">
	   <?php
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='6' and turno='M'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_man6=mysql_num_rows($resultado_representados);
	
	if($total_rep_man6>0){ echo $total_rep_man6."M"."  ";}
	  
	$conexion=conectarse_escuela();
    $consulta_representados="SELECT * FROM alumno WHERE
	retirado=0 and borrado=0 and ci_rep='$ci_rep' and nac_rep='$nac' and grado='6' and turno='T'";
	$resultado_representados=mysql_query($consulta_representados,$conexion);
	$total_rep_tarde6=mysql_num_rows($resultado_representados);
	
	if($total_rep_tarde6>0){ echo $total_rep_tarde6."T";} 
	  
	  ?>
      </td>
      <td align="center">
	  
	  
	  <?php 
	  
	  $total_rep_tarde=
	  $total_rep_tarde1+
	  $total_rep_tarde2+
	  $total_rep_tarde3+
	  $total_rep_tarde4+
	  $total_rep_tarde5+
	  $total_rep_tarde6;
	  
	  $total_rep_man=
	  $total_rep_man1+
	  $total_rep_man2+
	  $total_rep_man3+
	  $total_rep_man4+
	  $total_rep_man5+
	  $total_rep_man6;
	  
	  echo $total_general=$total_rep_tarde+$total_rep_man;
	  
	  $total_fin=$total_fin+$total_general;
	  
	  ?>
      </td>
    </tr>
    <?php }?>
    
    
    
    
    
    <tr>
      <td height="26" colspan="10" align="right" valign="middle" bgcolor="#F9F9F9"><strong>Total: </strong></td>
      <td width="71" height="26" align="center" valign="middle" bgcolor="#F9F9F9">
        <strong><?php echo $total_fin; ?>&nbsp;
        </strong></td>
      </tr>
</table>
    
    
    <p>
      <input type="submit" name="btnaccion" id="btnaccion" value="Imprimir" />
    </p>
</form>
</center>
</body>
</html>
