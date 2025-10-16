<?php
include ("conexiones.php");


// se envian los valores de las cajas de texto
$sec=($_POST['sec']);
$grado=$_POST['grado'];
$ci_prof=$_POST['ci_rep'];
$cod_curso=$_POST['cod_curso'];
$retirado=$_POST['retirado'];
$formu=$_POST['formu'];
$targe=$_POST['targe'];
$nac=trim($_POST['nac']);
$nac_rep=trim($_POST['nac_rep']);
$total_representantes=$_POST['total_representantes'];
$button=$_POST['button'];
$dir_pag=$_POST['dir_pag'];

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
	 
	  if (!($cod_curso)){
		$conexion=conectarse_escuela();
      $consulta_representantes="SELECT * FROM curso WHERE activo=1 order by cod_curso asc";
      $resultado_representantes=mysql_query($consulta_representantes,$conexion);
      $total_representantes=mysql_num_rows($resultado_representantes);
	    
		  
		  
		  
		  }else{
	  $conexion=conectarse_escuela();
      $consulta_representantes="SELECT * FROM curso WHERE cod_curso='$cod_curso' and activo=1 order by cod_curso asc";
      $resultado_representantes=mysql_query($consulta_representantes,$conexion);
      $total_representantes=mysql_num_rows($resultado_representantes);
	  if ($total_representantes<1){
		  
		  
		  
		   ?>
		  <script>
           alert('Este código curso no existe ó esta inactivo');
          </script>
         <?php }}
	 
	
	  
	  	
		break;
	  	
		 
	  	  }
       /*if($button=='Imprimir')
     	{
		$dir_pag="consulta_curso_imprimir.php";
		  }else{
		$dir_pag="consulta_curso.php";
		  }
	  */
	 
	  
	  
?>




<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>CONSULTA DE CURSO</title>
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

   
  <form id=<"form1" name="form1" method="post" action="<?php echo $dir_pag?>">
    
  <div class="caja" align="center" >
  <font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
    CONSULTA DE CURSO</font></div>
    
    
    
    
    
    <p>&nbsp;</p>
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr bgcolor="#CCCCCC">
      <td height="33" colspan="3" bgcolor="#D7D7D7"><strong>INTRODUZCA EL C&Oacute;DIGO DEL CURSO A CONSULTAR</strong></td>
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
         
      <td width="165" height="36" align="right"><strong>C&oacute;digo:</strong></td>

 
      <td width="120"><input name="cod_curso" type="text" id="cod_curso" value="<?php echo $cod_curso;?>" maxlength="12" size="20" /></td>
      <td width="294"><input type="submit" name="button" id="button" value="Buscar" /></td>
      </tr>
    <tr bgcolor="#CCCCCC">
      <td colspan="3" align="center" bgcolor="#D7D7D7"><strong>Nota: Para consultar todos los cursos activos deje caja de texto vacia y pulse el boton</strong></td>
    </tr>
    </table>
    <p>
      <?php if ($total_representantes>0){?>
    </p>
    <table width="61%" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr>
      <td height="33" align="center" bgcolor="#F9F9F9"><strong>C&eacute;dula Prof.</strong></td>
      <td height="33" colspan="2" align="center" bgcolor="#F9F9F9"><strong>Nombre y Apellidos</strong></td>
      <td height="33" align="center" bgcolor="#F9F9F9"><strong>Periodo Escolar</strong></td>
      <td width="66" height="33" align="center" bgcolor="#F9F9F9"><strong>Grado</strong></td>
      <td width="54" align="center" bgcolor="#F9F9F9"><strong>Secci&oacute;n</strong></td>
      <td width="62" align="center" bgcolor="#F9F9F9"><strong> Turno</strong></td>
      <td width="161" align="center" bgcolor="#F9F9F9"><strong>N&ordm; de Alumnos Inscritos en el curso</strong></td>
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
      <td width="82" height="36" align="right"><?php 
	  $nac_prof=$datos_representantes['nac_prof'];
	  $ci_prof=$datos_representantes['ci_prof'];
	  $ci_nac=$datos_representantes['nac_prof'].$datos_representantes['ci_prof'];
	  echo $ci_nac?></td>
      <td colspan="2">
      <?php
      $conexion=conectarse_escuela();
      $consulta_prof="SELECT * FROM prof WHERE nac_prof='$nac_prof' and ci_prof='$ci_prof'";
      $resultado_prof=mysql_query($consulta_prof,$conexion);
      $total_prof=mysql_num_rows($resultado_prof);
	  $datos_prof=mysql_fetch_array($resultado_prof)
      ?>
      &nbsp;<?php echo $nom_alu=$datos_prof['nom_prof'];?></td>
      <td width="66" align="center"><?php echo $periodo=$datos_representantes['periodo_escolar'];;?>
      </td>
      <td align="center"><?php echo $grado=$datos_representantes['grado'];?></td>
      <td align="center"><?php echo $seccion=$datos_representantes['sec'];?></td>
      <td align="center"><?php $turno1=$datos_representantes['turno'];
	                        if($turno1=="M"){$turno="MAÑANA";}
							else{$turno="TARDE";} 
							echo $turno;?></td>
      <td align="center"><?php 
	  $conexion=conectarse_escuela();
	  $cod=trim($datos_representantes['cod_curso']);
	  if (empty($cod_curso))
	  {
	  
	  $consulta_n_alu="SELECT * FROM alumno WHERE cod_curso='$cod'";
      $resultado_n_alu=mysql_query($consulta_n_alu,$conexion);
      $total_n_alu=mysql_num_rows($resultado_n_alu);
	  echo $n_alu=$total_n_alu;
	  
	  
	  
	  }else{
      $consulta_n_alu="SELECT * FROM alumno WHERE cod_curso='$cod'";
      $resultado_n_alu=mysql_query($consulta_n_alu,$conexion);
      $total_n_alu=mysql_num_rows($resultado_n_alu);
	  echo $n_alu=$total_n_alu;
	  }
	  
	  
	  
	  
	  
	  ?></td>
      <?php  }?>
    </tr>
    <tr>
      <td height="28" colspan="8" align="center">&nbsp;</td>
      </tr>
    <tr>
      <td height="18" colspan="8" align="center">&nbsp;</td>
    </tr>
    </table>
    <?php }?>
  </form>

</center>

</body>
</html>

