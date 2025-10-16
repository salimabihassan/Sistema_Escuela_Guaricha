<?php
include ("conexiones.php");
$ci_rep=$_POST['ci_rep'];
$nac_rep=$_POST['nac_rep'];
$ci_alu=$_POST['ci_alu'];
$nac_alu=$_POST['nac_alu'];


// Calcula la edad (formato: año/mes/dia)

function edad2($edad){
list($anio,$mes,$dia) = explode("-",$edad);
$anio_dif = date("Y") - $anio;
$mes_dif = date("m") - $mes;
$dia_dif = date("d") - $dia;
if ($dia_dif < 0 || $mes_dif < 0)
$anio_dif--;
return $anio_dif;
}

//Donde fentrada es:
function fentrada($cambio){
        $uno=substr($cambio, 0, 4);
        $dos=substr($cambio, 5, 2);
        $tres=substr($cambio, 8, 2);
        $resul = ($tres."/".$dos."/".$uno);
        return $resul;
    }  
$conexion=conectarse_escuela();

if (!empty($ci_alu)){
$consulta_representantes="SELECT * FROM alumno WHERE nac_alu='$nac_alu' and ci_alu='$ci_alu' and retirado=0 and borrado=0 order by ci_rep asc";
}else{
$consulta_representantes="SELECT * FROM alumno WHERE retirado=0 and borrado=0 order by ci_rep asc";

}
$resultado_representantes=mysql_query($consulta_representantes,$conexion);
$total_representantes=mysql_num_rows($resultado_representantes);
	
	 
	  
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>CONSULTA DE REPRESENTANTES</title>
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
 
  

<form id="form1" name="form1" method="post" action="consulta_alumno_ci.php">
 
 
    
   <p>           <!-- <strong>
    <font style="font-size:14px">
    <center>Registro Representante</center>
    </font>
    </strong>--></p>
    <div class="caja" align="center" >
<font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
CONSULTA DE ALUMNO POR C&Eacute;DULA</font></div>
    <table width="533" border="0" align="center" cellpadding="2" cellspacing="2">
      <tr bgcolor="#CCCCCC">
        <td height="33" colspan="3" bgcolor="#D7D7D7"><strong>INTRODUZCA LA C&Eacute;DULA DEL ALUMNO A CONSULTAR</strong></td>
      </tr>
      <tr>
        <script language="JavaScript" type="text/javascript">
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
        <td width="94" height="36" align="right"><strong>C&eacute;dula:</strong></td>
        <td width="207"><select name="nac_alu" size="1" id="nac_alu">
          <option value=" "></option>
          <option value="V-" <?php if ($nac_alu=='V-') {echo "selected='selected'"; }?>>V-</option>
          <option value="E-" <?php if ($nac_alu=='E-') {echo "selected='selected'"; }?>>E-</option>
        </select>          <input name="ci_alu" type="text" id="ci_alu" value="<?php echo $ci_alu;?>" maxlength="12" size="20" /></td>
        <td width="212"><input type="submit" name="button" id="button" value="Buscar" /></td>
      </tr>
      <tr bgcolor="#CCCCCC">
        <td colspan="3" align="center" bgcolor="#D7D7D7"><strong>Nota: Para consultar todos los Alumnos activos deje caja de texto vacia y pulse el bot&oacute;n Buscar</strong></td>
      </tr>
    </table>
    
      <p>&nbsp;</p>
      <table width="1056" border="0" align="center" cellpadding="2" cellspacing="2">
     <tr>
      <td width="18" height="26" align="center" valign="middle" bgcolor="#F9F9F9"><strong>N&ordm;</strong></td>
      <td width="86" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>Cedula</strong></td>
      <td width="172" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>Nombre</strong></td>
      <td width="88" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>Lugar de Nacimiento</strong></td>
      <td width="84" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>Fecha de Nacimiento</strong></td>
      <td colspan="6" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>Edad</strong></td>
      <td width="77" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>Sexo</strong></td>
      <td width="102" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>C&oacute;digo Curso</strong></td>
      <td width="102" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>C&eacute;dula Rep.</strong></td>
      <td width="230" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>Nombre del Rep</strong></td>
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
      <td align="center">&nbsp;<?php echo $nac_alu=$datos_representantes['nac_alu'];?><?php echo $ci_alu=$datos_representantes['ci_alu'];?></td>
      <td align="center">&nbsp;<?php echo $nom_alu=$datos_representantes['nom_alu'];?></td>
      <td align="center"><?php echo $lugar_nac=$datos_representantes['lugar_nac'];?></td>
      <td align="center">&nbsp;
        <?php 
	  $fecha_nac2=$datos_representantes['fecha_nac'];
	  $fecha=fentrada($fecha_nac2);
             $fecha_nac=$fecha;
	   echo $fecha_nac;?></td>
      <td colspan="6" align="center" valign="middle"><?php $edad=$datos_representantes['edad'];
	  echo $edad1=edad2($fecha_nac2);?></td>
      <td align="center" valign="middle"><?php $sexo1=$datos_representantes['sexo'];
	                        if($sexo1=="M"){$sexo="MASCULINO";}
							else{$sexo="FEMENINO";} 
							echo $sexo;?></td>
      <td align="center" valign="middle"><?php echo $cod_curso=$datos_representantes['cod_curso'];?></td>
      <td align="center" valign="middle"><?php echo $nac_rep=$datos_representantes['nac_rep']; echo $ci_rep=$datos_representantes['ci_rep'];?></td>
      <td align="center" valign="middle"> <?php 
      $consulta_rep="SELECT * FROM rep WHERE nac='$nac_rep' and ci_rep='$ci_rep'";
      $resultado_rep=mysql_query($consulta_rep,$conexion);
      $datos_rep=mysql_fetch_array($resultado_rep);
      echo $nom_rep=$datos_rep['nom_rep'];?></td>
      </tr>
    <?php }?>
      <td height="26" align="right" valign="middle" bgcolor="#F9F9F9"><strong><?php echo $i; ?></strong></td>
      <td height="26" colspan="14" align="left" valign="middle" bgcolor="#F9F9F9"><strong>Total consultados</strong>
        <strong>&nbsp;
        </strong></td>
      </tr>
</table>
   <p>&nbsp;</p>
</form>
</center>
</body>
</html>
