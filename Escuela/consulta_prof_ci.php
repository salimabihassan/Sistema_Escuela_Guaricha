<?php
include ("conexiones.php");
$ci_prof=$_POST['ci_prof'];
$nac_prof=$_POST['nac_prof'];
$conexion=conectarse_escuela();

if (!empty($ci_prof)){
$consulta_representantes="SELECT * FROM prof WHERE nac_prof='$nac_prof' and ci_prof='$ci_prof' and retirado=0 and activo=1 order by ci_prof asc";
}else{
$consulta_representantes="SELECT * FROM prof WHERE retirado=0 and activo=1 order by ci_prof asc";

}
$resultado_representantes=mysql_query($consulta_representantes,$conexion);
$total_representantes=mysql_num_rows($resultado_representantes);
	
	 
	  
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>CONSULTA DE PROFESOR POR C&Eacute;DULA</title>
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
 
  

<form id="form1" name="form1" method="post" action="consulta_prof_ci.php">
 
 
    
   <p>           <!-- <strong>
    <font style="font-size:14px">
    <center>Registro Representante</center>
    </font>
    </strong>--></p>
    <div class="caja" align="center" >
<font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
CONSULTA DE PROFESOR POR C&Eacute;DULA</font></div>
    <table width="533" border="0" align="center" cellpadding="2" cellspacing="2">
      <tr bgcolor="#CCCCCC">
        <td height="33" colspan="3" bgcolor="#D7D7D7"><strong>INTRODUZCA LA C&Eacute;ULA DEL PROFESOR A CONSULTAR</strong></td>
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
        <td width="190"><select name="nac_prof" size="1" id="nac_prof">
          <option value=" "></option>
          <option value="V-" <?php if ($nac_prof=='V-') {echo "selected='selected'"; }?>>V-</option>
          <option value="E-" <?php if ($nac_prof=='E-') {echo "selected='selected'"; }?>>E-</option>
        </select>          <input name="ci_prof" type="text" id="ci_prof" value="<?php echo $ci_prof;?>" maxlength="12" size="20" /></td>
        <td width="229"><input type="submit" name="button" id="button" value="Buscar" /></td>
      </tr>
      <tr bgcolor="#CCCCCC">
        <td colspan="3" align="center" bgcolor="#D7D7D7"><strong> Nota: Para consultar todos los Profesores activos deje caja de texto vacia y pulse el bot&oacute;n</strong></td>
      </tr>
    </table>
    <p>&nbsp;</p>
   <table width="1052" border="0" align="center" cellpadding="2" cellspacing="2">
     <tr>
      <td width="22" height="26" align="center" valign="middle" bgcolor="#F9F9F9"><strong>N&ordm;</strong></td>
      <td width="25" align="center" valign="middle" bgcolor="<?php echo $color; ?>">&nbsp;</td>
      <td width="91" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>C&eacute;dula</strong></td>
      <td width="357" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>Nombre y Apellidos del Representante</strong></td>
      <td colspan="6" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>Direcci&oacute;n</strong></td>
      <td width="130" align="center" valign="middle" bgcolor="<?php echo $color; ?>"><strong>Tel&eacute;fonos</strong></td>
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
      <td align="center"><?php echo $nac_prof=$datos_representantes['nac_prof'];?></td>
      <td align="right"><?php echo $ci_prof=$datos_representantes['ci_prof'];?>&nbsp;</td>
      <td align="left">&nbsp;<?php echo $datos_representantes['nom_prof'];?></td>
      <td colspan="6" align="center" valign="middle">&nbsp;<?php echo $datos_representantes['dir_prof'];?></td>
      <td align="center" valign="middle">&nbsp;<?php echo $datos_representantes['tlf_prof'];?></td>
      </tr>
    <?php }?>
      <td height="26" align="right" valign="middle" bgcolor="#F9F9F9"><strong><?php echo $i; ?></strong></td>
      <td height="26" colspan="10" align="left" valign="middle" bgcolor="#F9F9F9"><strong>Total consultados</strong>
        <strong>&nbsp;
        </strong></td>
      </tr>
</table>
   <p>&nbsp;</p>
</form>
</center>
</body>
</html>
