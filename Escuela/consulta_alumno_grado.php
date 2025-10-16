<?php
include ("conexiones.php");


// se envian los valores de las cajas de texto
$sec=($_POST['sec']);
$grado=$_POST['grado'];
$tlf_rep=$_POST['tlf_rep'];
$dir_rep=$_POST['dir_rep'];
$id_rep=$_POST['id_rep'];
$retirado=$_POST['retirado'];

$nac=trim($_POST['nac']);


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
      $consulta_representantes="SELECT * FROM alumno WHERE grado='$grado' and seccion='$sec' and retirado=0 and borrado=0";
      $resultado_representantes=mysql_query($consulta_representantes,$conexion);
      $total_representantes=mysql_num_rows($resultado_representantes);
	
	  
	  	
		break;
		
		case "Imprimir": //caso buscar
		
		echo hola.$button;
		
		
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
   
  <form id="form1" name="form1" method="post" action="consulta_alumno_grado.php">
    
  <div class="caja" align="center" >
  <font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
    CONSULTA DE ALUMNOS POR GRADO</font></div>
    
    
    
    
    
    <p>&nbsp;</p>
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr bgcolor="#CCCCCC">
      <td height="33" colspan="6" bgcolor="#D7D7D7"><strong>INTRODUZCA EL GRADO Y LA SECCI&Oacute;N A CONSULTAR</strong></td>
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
         
      <td width="80" height="36" align="right">Grado:</td>
      <td width="129"><select name="grado" size="1" id="grado">
        <option value=" " selected="selected"></option>
        <option value="1"<?php if ($grado=='1') {echo "selected='selected'"; }?>>1ro</option>
        <option value="2"<?php if ($grado=='2') {echo "selected='selected'"; }?>>2do</option>
        <option value="3"<?php if ($grado=='3') {echo "selected='selected'"; }?>>3ro</option>
        <option value="4"<?php if ($grado=='4') {echo "selected='selected'"; }?>>4to</option>
        <option value="5"<?php if ($grado=='5') {echo "selected='selected'"; }?>>5to</option>
        <option value="6"<?php if ($grado=='6') {echo "selected='selected'"; }?>>6to</option>
      </select>
        <input type="submit" name="button" id="button" value="Buscar" /></td>
      <td width="57">Secci&oacute;n:</td>
      <td width="59"><select name="sec" size="1" id="sec">
        <option value=" "></option>
        <option value="A"<?php if ($sec=='A') {echo "selected='selected'"; }?>>A</option>
        <option value="B"<?php if ($sec=='B') {echo "selected='selected'"; }?>>B</option>
      </select></td>
      <td width="163">N&ordm; de Alumnos del Curso:</td>
      <td width="73" align="left">&nbsp;<?php echo $n_alu=$total_representantes;?></td>
    </tr>
    <tr bgcolor="#CCCCCC">
      <td colspan="6" align="center" valign="middle" bgcolor="#D7D7D7"><p><strong>Nota: Verifique los datos ante de pulsar el boton Buscar</strong></p>        </strong></td>
    </tr>
    </table>
    <p><?php if ($total_representantes>0){?></p>
    <table width="80%" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr>
      <td height="33" align="center" bgcolor="#F9F9F9"><strong>C&eacute;dula</strong></td>
      <td height="33" align="center" bgcolor="#F9F9F9"><strong>Nombre y Apellidos</strong></td>
      <td height="33" align="center" bgcolor="#F9F9F9"><strong>Sexo</strong></td>
      <td width="364" height="33" align="center" bgcolor="#F9F9F9"><strong>Direcci&oacute;n</strong></td>
      <td width="60" align="center" bgcolor="#F9F9F9"><strong> Turno</strong></td>
      <td width="77" align="center" bgcolor="#F9F9F9"><strong>Fecha de Nacimiento</strong></td>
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
      <td width="302">&nbsp;<?php echo $nom_alu=$datos_representantes['nom_alu'];?></td>
      <td width="72" align="center"><?php $sexo1=$datos_representantes['sexo'];
	                        if($sexo1=="M"){$sexo="MASCULINO";}
							else{$sexo="FEMENINO";} 
							echo $sexo;?>
                       </td>
      <td align="left"><?php echo $dir_alu=$datos_representantes['dir_alu'];?></td>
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
      <td height="49" colspan="6" align="center">&nbsp;&nbsp;&nbsp;&nbsp;
  <input type="submit" name="button" id="button" value="Imprimir" />&nbsp;</td>
    </tr>
    <tr>
      <td colspan="6" align="center"><strong>Nota: Verifique los datos antes de pulsar el boton Imprimir</strong></strong></td>
    </tr>
    </table>
    <?php }?>
  </form>

</center>
</body>
</html>
