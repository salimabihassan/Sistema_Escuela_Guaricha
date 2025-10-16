<?php
include ("conexiones.php");


// se envian los valores de las cajas de texto
$sec=($_POST['sec']);
$grado=$_POST['grado'];
$ci_prof=$_POST['ci_rep'];
$retirado=$_POST['retirado'];
$peri=$_POST['peri'];
$cod_curso=$_POST['cod_curso'];
$nac=trim($_POST['nac']);
$nac_rep=trim($_POST['nac_rep']);
$total_representantes=$_POST['total_representantes'];
$button=$_POST['button'];
$fecha_nac=$_POST['fecha_nac'];
$fechamysql=trim($_POST['fechamysql']);

   $conexion=conectarse_escuela();
   
   //Donde fentrada es:
function fentrada($cambio){
        $uno=substr($cambio, 0, 4);
        $dos=substr($cambio, 5, 2);
        $tres=substr($cambio, 8, 2);
        $resul = ($tres."/".$dos."/".$uno);
        return $resul;
    }  

 switch ($button) {
 
	  case "Buscar": //caso buscar
	  
	  //validar datos

	  $conexion=conectarse_escuela();
	 
	if (!empty($ci_rep)){
$consulta_representantes="SELECT * FROM retiro WHERE periodo_escolar='$peri'";
}else{
$consulta_representantes="SELECT * FROM retiro";

}
      $resultado_representantes=mysql_query($consulta_representantes,$conexion);
      $total_representantes=mysql_num_rows($resultado_representantes);
	  if ($total_representantes<1){
		  
		  
		  
		   ?>
		  <script>
           alert('En este periodo no hay retiros de alumnos Registrado');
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
   
  <form id=<"form1" name="form1" method="post" action="consulta_retiros_periodo.php">
    
  <div class="caja" align="center" >
  <font class="sombra" color="#000" face="Arial Black, Gadget, sans-serif" size="5">
    CONSULTA DE ALUMNOS RETIRADOS POR PERIODO ESCOLAR</font></div>
    
    
    
    
    
    <p>&nbsp;</p>
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr bgcolor="#CCCCCC">
      <td height="33" colspan="3" bgcolor="#D7D7D7"><strong>INTRODUZCA EL PERIODO A CONSULTAR</strong></td>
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
         
      <td width="165" height="36" align="right"><strong>Periodo Escolar:</strong></td>
      <td width="120"><input name="peri" type="text" id="peri" value="<?php echo $peri;?>" maxlength="12" size="20" /></td>
      <td width="294"><input type="submit" name="button" id="button" value="Buscar" /></td>
      </tr>
    <tr bgcolor="#CCCCCC">
      <td colspan="3" align="center" bgcolor="#D7D7D7"><strong>Nota: Verifique los datos ante de pulsar el boton Buscar</strong></td>
    </tr>
    </table>
    <p>
      <?php if ($total_representantes>0){?>
    </p>
    <table width="75%" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr>
      <td height="33" align="center" bgcolor="#F9F9F9"><strong>C&eacute;dula Alumno</strong></td>
      <td height="33" colspan="2" align="center" bgcolor="#F9F9F9"><strong>Nombre y Apellidos</strong></td>
      <td height="33" align="center" bgcolor="#F9F9F9"><strong>Fecha del Retiro</strong></td>
      <td width="342" height="33" align="center" bgcolor="#F9F9F9"><strong>Observaci&oacute;n</strong></td>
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
      <td width="135" height="22" align="right"><?php 
	  $nac_alu=$datos_representantes['nac_alu'];
	  $ci_alu=$datos_representantes['ci_alu'];
	  $ci_nac=$datos_representantes['nac_alu'].$datos_representantes['ci_alu'];
	  echo $ci_nac?></td>
      <td colspan="2">
      <?php
      $conexion=conectarse_escuela();
      $consulta_prof="SELECT * FROM alumno WHERE nac_alu='$nac_alu' and ci_alu='$ci_alu'";
      $resultado_prof=mysql_query($consulta_prof,$conexion);
      $total_prof=mysql_num_rows($resultado_prof);
	  $datos_prof=mysql_fetch_array($resultado_prof)
      ?>
      &nbsp;<?php echo $nom_alu=$datos_prof['nom_alu'];?></td>
      <?php $fecha_nac=$periodo_actual=$datos_representantes['fecha_ret'];
			 $fecha=fentrada($fecha_nac);
             $fecha_nac=$fecha;?>
      <td width="127" align="center"><?php echo $fecha_nac;?>
      </td>
      <td align="center"><?php echo $resultado=$datos_representantes['observacion'];?></td>
      <?php  }?>
    </tr>
    <tr>
      <td height="28" colspan="5" align="center">&nbsp;</td>
      </tr>
    <tr>
      <td colspan="5" align="center"><strong>Nota: Verifique los datos ante de pulsar uno de los botones</strong></strong></td>
    </tr>
    </table>
    <?php }?>
  </form>

</center>
</body>
</html>
