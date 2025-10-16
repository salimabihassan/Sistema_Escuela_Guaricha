<?php
include ("conexiones.php");
$conexion=conectarse_escuela();
$fecha_insc=date("d/m/Y");
$btnaccion=$_POST['btnaccion'];
$total_sql=$_POST['total_sql'];
$txtnac_promover=$_POST['txtnac_promover'];
$txtced_promover=$_POST['txtced_promover'];


if ($_POST['btnaccion']=='Recuparar'){
	
	
	for ($i = 1; $i<=$total_sql;$i++)
	{
	  $chkreprovar[$i]=($_POST["chkreprovar".$i]);
	  $txtnac_promover[$i]=($_POST["txtnac_promover".$i]);
	  $txtced_promover[$i]=($_POST["txtced_promover".$i]);
	}
}





switch ($btnaccion) {



case "Recuparar":
//validar datos
	 
	 
	 	 
	
	  for ($i = 1; $i<=$total_sql;$i++)
	{
	$chkreprovar[$i];
	if($chkreprovar[$i]=="SI"){
		
	$conexion=conectarse_escuela();
	 $nac_prof=$txtnac_promover[$i];
	 $ci_prof=$txtced_promover[$i];
		  
	$consulta="update prof set retirado=0
						   where ci_prof='$ci_prof' and nac_prof='$nac_prof'";
		$resultado= mysql_query($consulta,$conexion);
		$total= mysql_affected_rows($conexion);
	  }	
	
	  }
	  
	
	
		 
		break;
		

 


}
?>






<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>PAPELERA DE RECICLAJE</title>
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
 
  

<form id="form1" name="form1" method="post" action="papelera_PROF.php">
 
   
   <div class="caja">
     <font class="sombra" color="#00366C"  face="Arial Black, Gadget, sans-serif" size="5">
PAPELERA DE RECICLAJE DEL PROFESOR
     </font>
   Fecha:<?php echo $fecha_insc;?>
   <input name="fecha_insc2" type="hidden" id="fecha_insc2" value="<?php echo $fecha_insc;?>" maxlength="150" size="20" />
   </div>
   <p>
     <?php
	$consulta_sql="SELECT *  FROM prof WHERE retirado=1";
    $resultado_sql=mysql_query($consulta_sql,$conexion);
	 $total_sql=mysql_num_rows($resultado_sql);
	 ?> 
    </p>
   <table width="60%" border="0" align="center" cellpadding="2" cellspacing="2">
     <tr>
     <td height="26" colspan="2" align="center"><strong>Nro.</strong></td>
     <td width="131" align="center"><strong>Cédula</strong></td>
     <td width="440" align="center"><strong>Nombre</strong></td>
     <td width="128" align="center"><strong>Recuperar</strong></td>
	</tr>
	 <?php
	$i=0;
	$fila=1; 
	while ($datos_sql=mysql_fetch_array($resultado_sql))
	{
	$resto=$fila % 2;
		  if ($resto==0)  $color ="#FFFFFF";   else    $color ="#CCEEFF"; 
		  $fila++;
	
	
	$i++;
	?>
    
    <tr bgcolor="<?php echo $color; ?>">
    
    
    <td colspan="2" align="center">
      <?php echo $i?>
    </td>
		<td align="right">
		  
		  <?php echo $datos_sql['nac_prof'].$datos_sql['ci_prof'];?>
		  <input name="txtnac_promover<?php echo $i; ?>" type="hidden" value="<?php echo $txtnac_promover=$datos_sql['nac_prof']?>" />
		  <input name="txtced_promover<?php echo $i; ?>" type="hidden" value="<?php echo $txtced_promover=$datos_sql['ci_prof']?>" />
		  
		  
        </td>
        <td align="left"> <?php echo $datos_sql['nom_prof']?></td>
		<td align="center">

        
          <input type="checkbox"  name="chkreprovar<?php echo $i; ?>"
           <?php if ($chkreprovar[$i]=='SI') echo "checked='checked'"?> value="SI" >
        </td>
     
 


<?php }?>


<tr>
     <td height="26" colspan="5" align="center">
     
     <input type="submit" name="btnaccion" id="btnaccion" value="Recuparar" />
     <input name="total_sql" type="hidden" value="<?php echo $total_sql; ?>" />
     </td>
    
</table>

</form>  
    
    
       



</center>
</body>
</html>
