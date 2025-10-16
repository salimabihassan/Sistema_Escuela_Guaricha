<?php
include ("conexiones.php");
$conexion=conectarse_escuela();




$cod_curso=strtoupper(($_POST['cod_curso'])); 
$n_alu_curso=$_POST['n_alu_curso'];
$grado=$_POST['grado']; 
$sec=$_POST['sec'];
$turno=$_POST['turno'];
$peri=$_POST['peri'];

$fecha_insc=date("d/m/Y");


$cmbcursos=$_POST['cmbcursos'];

$grado_prox=substr($cmbcursos,0,1); 
$sec_prox=substr($cmbcursos,1,1); 
if($sec_prox=='A'){ $turno_prox="M";}
if($sec_prox=='B'){ $turno_prox="T";}
$peri_prox=substr($cmbcursos,2); 



$btnaccion=$_POST['btnaccion'];

$total_sql=$_POST['total_sql'];

if ($_POST['btnaccion']=='Promover'){
	
	
	for ($i = 1; $i<=$total_sql;$i++)
	{
	 $chkreprovar[$i]=($_POST["chkreprovar".$i]);
	 $txtnac_promover[$i]=($_POST["txtnac_promover".$i]);
	 $txtced_promover[$i]=($_POST["txtced_promover".$i]);
	}
}





switch ($btnaccion) {



case "Consultar": //caso buscar
	  
	  //validar datos
	 
	 
	 	 if(empty($cod_curso)){
	     ?><script>
            alert('Debe escribir la Código del curso a Promover');
            </script>
            <?php
		  break;
			}
			
	  //3. se establece la intrucción sql
	 $conexion=conectarse_escuela(); 
	 $consulta_curso="SELECT * FROM alumno WHERE cod_curso='$cod_curso'";
	 $resultado_curso=mysql_query($consulta_curso,$conexion);
	  $total_curso=mysql_num_rows($resultado_curso);
	  
	  if ($total_curso>0){
	   $datos_curso=mysql_fetch_array($resultado_curso);
		 $cod_curso=$datos_curso['cod_curso'];
		 $grado=substr($cod_curso,0,1);
		 $sec=substr($cod_curso,1,1);
		 
		 $turno=$datos_curso['turno'];
		 $peri=$datos_curso['periodo'];
		 $n_alu_curso=$total_curso;
	
		 
				}
		break;
		
		
		
		
		
		

case "Promover":
//validar datos
	 
	 
	 	 if(empty($cod_curso)){
	     ?><script>
            alert('Debe escribir la Código del curso Actual');
            </script>
            <?php
		  break;
			}
	 
	 
	  if(empty($cmbcursos)){
	     ?><script>
            alert('Debe escribir la Código del curso Proximo');
            </script>
            <?php
		  break;
			}
	
	  for ($i = 1; $i<=$total_sql;$i++)
	{
	$chkreprovar[$i];
	if($chkreprovar[$i]=="SI"){$resultado_alumno="REPROBADO";}
	else{$resultado_alumno="APROBADO";}
	$nac_alu=$txtnac_promover[$i];
	$ci_alu=$txtced_promover[$i];
	
	$conexion=conectarse_escuela();
	  if ($resultado_alumno=="APROBADO"){
	 $consulta_promover="insert into promocion(nac_alu,
											  ci_alu,
											  cod_curso,
											  periodo_actual,
											  resultado,
											  curso_promovido)
	 values ('$nac_alu',
	 		 '$ci_alu',
			 '$cod_curso',
			 '$peri',
			 '$resultado_alumno',
			 '$cmbcursos')";
	  }else{
		 $cod_curso_nuevo=strtoupper(substr($cod_curso,0,2).$peri_prox);
		 $consulta_promover="insert into promocion(nac_alu,
											  ci_alu,
											  cod_curso,
											  periodo_actual,
											  resultado,
											  curso_promovido)
	 values ('$nac_alu',
	 		 '$ci_alu',
			 '$cod_curso',
			 '$peri',
			 '$resultado_alumno',
			 '$cod_curso_nuevo')"; 
		  
		  
		  
		  
		  
		  }
	
	$resultado_promover=mysql_query($consulta_promover,$conexion);
	$total_promover=mysql_affected_rows($conexion);
	
	if ($resultado_alumno=="APROBADO"){
	$conexion=conectarse_escuela();	
	$consulta_actualizar="UPDATE alumno SET
	 	grado= '$grado_prox',
		seccion= '$sec_prox',
		periodo= '$peri_prox',
		turno= '$turno_prox',
		cod_curso= '$cmbcursos'
		
		WHERE nac_alu='$nac_alu' and ci_alu ='$ci_alu'";
	}else{
		$cod_curso_nuevo=strtoupper(substr($cod_curso,0,2).$peri_prox);
		$conexion=conectarse_escuela();
		$consulta_actualizar="UPDATE alumno SET
		periodo= '$peri_prox',
		cod_curso= '$cod_curso_nuevo'
		
		WHERE nac_alu='$nac_alu' and ci_alu ='$ci_alu'";
			}
		
		$resultado_actualizar= mysql_query($consulta_actualizar,$conexion);
		$total_actualizar= mysql_affected_rows($conexion);
		
	} 
	
	
	
		$conexion=conectarse_escuela();
		$consulta_actualizar_curso="UPDATE curso SET
		activo= 0
		WHERE cod_curso='$cod_curso'";
			
		$resultado_actualizar_curso= mysql_query($consulta_actualizar_curso,$conexion);
		$total_actualizar_curso= mysql_affected_rows($conexion);
	  	if($total_actualizar_curso>0)
		
		
		{
			
			?><script>
            alert('Promocion Realizada ...!!!');
            </script>
            <?php
			
			
			
			
			}
	  
	
	
		 
		break;
		

 


}
?>






<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>REGISTRAR PROMOCI&Oacute;N DE GRADO</title>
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
 
  

<form id="form1" name="form1" method="post" action="registrar_promocion.php">
 
   
   <div class="caja">
     <font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
REGISTRAR PROMOCI&Oacute;N DE GRADO
     </font>
   Fecha:<?php echo $fecha_insc;?>
   <input name="fecha_insc2" type="hidden" id="fecha_insc2" value="<?php echo $fecha_insc;?>" maxlength="150" size="20" />
   </div>
    
    
    
    
    
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr align="left">
      <td height="26" colspan="8" bgcolor="#E9E9E9"><strong>INTRODUZCA LOS DATOS DEL GRADO ACTUAL: </strong></td>
      </tr>
    <tr align="left">
      <td height="16" colspan="2" bgcolor="#F9F9F9">C&oacute;digo Curso:</td>
      <td colspan="2" bgcolor="#F9F9F9"><input name="cod_curso" type="text" id="cod_curso" value="<?php echo $cod_curso;?>"  maxlength="12" size="20" /></td>
      <td width="54" bgcolor="#F9F9F9"><input type="submit" name="btnaccion" id="btnaccion" value="Consultar" /></td>
      <td colspan="2" bgcolor="#F9F9F9">N&uacute;mero de Alumnos en el Curso:</td>
      <td width="99" bgcolor="#F9F9F9"><input name="n_alu_curso" type="text" id="n_alu_curso" value="<?php echo $n_alu_curso;?>" size="4" maxlength="4" readonly="readonly" /></td>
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
         
      <td width="53" height="6" bgcolor="#E9E9E9">Grado:</td>
      <td width="41" bgcolor="#E9E9E9"><input name="grado" type="text" id="grado" value="<?php echo $grado;?>" size="4" maxlength="4" readonly="readonly" /></td>
      <td width="53" bgcolor="#E9E9E9">Secci&oacute;n:</td>
      <td width="68" bgcolor="#E9E9E9"><input name="sec" type="text" id="sec" value="<?php echo $sec;?>" size="4" maxlength="4" readonly="readonly" /></td>
      <td bgcolor="#E9E9E9">Turno:</td>
      <td width="58" bgcolor="#E9E9E9"><input name="turno" type="text" id="turno" value="<?php echo $turno;?>" size="7" maxlength="7" readonly="readonly" /></td>
      <td width="123" bgcolor="#E9E9E9">Periodo Escolar:</td>
      <td bgcolor="#E9E9E9"><input name="peri" type="text" id="peri" value="<?php echo $peri;?>" size="10" maxlength="11" readonly="readonly" /></td>
    </tr>
    
    </table>
    
    
    <p>
      <?php if ($n_alu_curso>0 ){ ?>
    </p>
    <p>
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr align="left">
      <td height="26" colspan="8" bgcolor="#E9E9E9"><strong>INTRODUZCA LOS DATOS DEL GRADO A PROMOVER: </strong></td>
      </tr>
    <tr align="left">
      <td height="16" colspan="2" bgcolor="#FFFFFF">C&oacute;digo Curso:</td>
      <td colspan="6" bgcolor="#FFFFFF">
        
        <select name="cmbcursos" onChange="submit();">
          <option value=""></option>
          <?php
		    $coneccion=conectarse_escuela();
			$consulta_curso="select * from curso where activo=1  order by cod_curso";
			$resultado_curso=mysql_query($consulta_curso);
			$datos_curso=mysql_fetch_array($resultado_curso);
			do{
				$codigo_curso=$datos_curso["cod_curso"];
				$seleccionado="";
				if ($cmbcursos==$codigo_curso) $seleccionado='selected'
				?>
          <option value="<?php echo $codigo_curso; ?>" <?php echo $seleccionado;?>> <?php echo $codigo_curso; ?></option>
          <?php				
				
				
				
			}while ($datos_curso=mysql_fetch_array($resultado_curso));
		?>
          </select>
        
        
        
        
      </td>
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
         
      <td width="53" height="6" bgcolor="#E9E9E9">Grado:</td>
      <td width="41" bgcolor="#E9E9E9"><input name="grado_prox" type="text" id="grado_prox" value="<?php echo $grado_prox;?>" size="4" maxlength="4" readonly="readonly" /></td>
      <td width="53" bgcolor="#E9E9E9">Secci&oacute;n:</td>
      <td width="68" bgcolor="#E9E9E9"><input name="sec_prox" type="text" id="sec_prox" value="<?php echo $sec_prox;?>" size="4" maxlength="4" readonly="readonly" /></td>
      <td width="54" bgcolor="#E9E9E9">Turno:</td>
      <td width="58" bgcolor="#E9E9E9"><input name="turno_prox" type="text" id="turno_prox" value="<?php echo $turno_prox;?>" size="7" maxlength="7" readonly="readonly" /></td>
      <td width="123" bgcolor="#E9E9E9">Periodo Escolar:</td>
      <td width="99" bgcolor="#E9E9E9"><input name="peri_prox" type="text" id="peri_prox" value="<?php echo $peri_prox;?>" size="10" maxlength="11" readonly="readonly" /></td>
    </tr>
    
    </table>
    
    
    
    
    
    
    </p>
    <?php
	$consulta_sql="SELECT *  FROM alumno WHERE cod_curso='$cod_curso' and retirado=0 and borrado=0";
    $resultado_sql=mysql_query($consulta_sql,$conexion);
	 $total_sql=mysql_num_rows($resultado_sql);
	 ?> 
	   <table width="60%" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr>
     <td height="26" colspan="2" align="center"><strong>Nro.</strong></td>
     <td width="147" align="center"><strong>Cédula</strong></td>
     <td width="390" align="center"><strong>Nombre</strong></td>
     <td width="89" align="center"><strong>Repitiente</strong></td>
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
    
    
    <td colspan="2" align="center" bgcolor="<?php echo $color; ?>">
      <?php echo $i?>
    </td>
		<td align="right" bgcolor="<?php echo $color; ?>">
		  
		  <?php echo $datos_sql['nac_alu'].$datos_sql['ci_alu'];?>
		  <input name="txtnac_promover<?php echo $i; ?>" type="hidden" value="<?php echo $txtnac_promover=$datos_sql['nac_alu']?>" />
		  <input name="txtced_promover<?php echo $i; ?>" type="hidden" value="<?php echo $txtced_promover=$datos_sql['ci_alu']?>" />
		  
		  
	     </td>
        <td align="left" bgcolor="<?php echo $color; ?>"> <?php echo $datos_sql['nom_alu']?></td>
		<td align="center" bgcolor="<?php echo $color; ?>">
        
          <input type="checkbox"  name="chkreprovar<?php echo $i; ?>"
           <?php if ($chkreprovar[$i]=='SI') echo "checked='checked'"?> value="SI" >
          </td>
     
 


<?php }?>


<tr>
     <td height="26" colspan="5" align="center" bgcolor="#E9E9E9">
     
     <input type="submit" name="btnaccion" id="btnaccion" value="Promover" />
     <input name="total_sql" type="hidden" value="<?php echo $total_sql; ?>" />
     </td>
     </tr>

    
  </table>

</form>  
    
    
       
  <?php } ?>


</center>
</body>
</html>
