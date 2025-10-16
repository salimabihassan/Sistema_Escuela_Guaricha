<?php
include ("conexiones.php");
$conexion=conectarse_escuela();
// se envian los valores de las cajas de texto
$id_curso=($_POST['id_curso']);
$cod_curso=$_POST['cod_curso'];
$nac_prof=trim($_POST['nac_prof']);
$ci_prof=$_POST['ci_prof'];
$nom_prof=$_POST['nom_prof'];
$grado=$_POST['grado'];
$sec=$_POST['sec'];
$turno=$_POST['turno'];
$peri=$_POST['peri'];
$button=$_POST['button'];
 //Estructura repetitiva "switch"
 
   
   $cod_curso=$grado.$sec.$peri;
 $cod_curso=strtoupper($cod_curso);
 
 switch ($button) {
 
      case "Registrar": //caso insertar
	  
	  
	 //validar datos
	
	if(empty($cod_curso)){
	  $cod_curso=$grado.$sec.$peri;
	  }
	
	 if(empty($nac_prof)){
	  ?><script>
      alert('Debe seleccionar una Nacionalidad ');
      </script><?php
	  $button="";
	  break;
	  }
	
	  if(empty($ci_prof)){
	  ?><script>
            alert('El campo Cedula no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}
    
	if(empty($grado)){
	  ?><script>
            alert('El campo grado no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}
	if(empty($sec)){
	  ?><script>
            alert('El campo sección no puede estar vacio...');
            </script>
     <?php
	$button="";
	 break;
	}
	if(empty($turno)){
	  ?><script>
      alert('El campo Turno no puede estar vacio...');
      </script><?php
	  $button="";
	  break;
	  }
	if(empty($peri)){
	  ?><script>
      alert('El campo Periodo no puede estar vacio...');
      </script><?php
	  $button="";
	  break;
	  }
	
	$consulta_buscar="SELECT * FROM curso WHERE cod_curso='$cod_curso'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar==0){
		$consulta_buscar2="SELECT * FROM prof WHERE ci_prof='$ci_prof' and nac_prof='$nac_prof'";
	    $resultado_buscar2=mysql_query($consulta_buscar2,$conexion);
	    $total_buscar2=mysql_num_rows($resultado_buscar2);
	    if ($total_buscar2>0){
         $sql_registrar2="insert into curso(cod_curso,nac_prof,ci_prof,grado,sec,turno,periodo_escolar,activo) values 
                          ('$cod_curso','$nac_prof','$ci_prof','$grado','$sec','$turno','$peri',1)";
         $resultado_registrar2=mysql_query($sql_registrar2,$conexion)
	                    or die("Problemas en el select".mysql_error());
         mysql_close($conexion);
    			?>
		<script>
            alert('El curso fue almacenado con exito');
            </script>
            <?php
			$button="";
	  break;
	  }
	  else{
		  ?><script>
            alert('La Cédula del Profesor no esta registrada...!!!');
            </script>
     <?php
	$button="";
	 break;
	  }
	  }
	  else{
		  ?><script>
            alert('Este Codigo de curso ya fue registrado...!!!');
            </script>
     <?php
	$button="";
	 break;
	  }
	  
		  
		  case "Consultar": //caso buscar
	  
	  //validar datos
		  
	 
	 if(empty($nac_prof)){
			?>
<script>
            alert('Debe seleccionar una Nacionalidad ');
            </script>
            <?php
			$button="";
		  break;
			}
			
			
	 if(empty($ci_prof)){
			?>
<script>
            alert('Debe seleccionar Cedula Valida...');
            </script>
            <?php
			$button="";
		  break;
			}
	  
	  
	  ///////////////
	  
	  
	  
	  //3. se establece la intrucción sql
	  $consulta_buscar="SELECT * FROM prof WHERE ci_prof='$ci_prof' and nac_prof='$nac_prof'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
	
	  	 $datos_buscar=mysql_fetch_array($resultado_buscar);
		  $retirado=$datos_buscar['retirado'];
		  if ($retirado==0){
		   $nac_prof=$datos_buscar['nac_prof'];
		   $nom_prof=$datos_buscar['nom_prof'];
		  }
		  else{
			?>
             <script>
              alert('Este Nro. de Cedula fue eliminado de la Base de Datos, Para Recuperarlo Vaya a la Papelera de Reciclaje...!!!');
             </script>
            <?php
			$nom_prof="";
		     }
			 break;
		 
		 }
		else{
		 $nom_prof="";
		?>
        <script>
         alert('Cedula No Registrada...!!!');
        </script>
        <?php
		}
		break;
	
		  
		  
		  
		  
		  
		  
	  case "Buscar": //caso buscar
	  
	  //validar datos
	 
	 
	 if(empty($cod_curso)){
			?>
<script>
            alert('Debe seleccionar el grado, Sección, el periodo y luego oprimir el botón Generar');
            </script>
            <?php
			$button="";
		  break;
			}
			
	 
	  
	  ///////////////
	  
	  
	  
	  //3. se establece la intrucción sql
	  $consulta_buscar="SELECT * FROM curso WHERE cod_curso='$cod_curso'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
	
	  	 $datos_buscar=mysql_fetch_array($resultado_buscar);
		  
		 $id_curso=$datos_buscar['id_curso'];
		 $nac_prof=$datos_buscar['nac_prof'];
		 $nom_prof=$datos_buscar['nom_prof'];
		 $ci_prof=$datos_buscar['ci_prof'];
		 $grado=$datos_buscar['grado'];
		 $sec=$datos_buscar['sec'];
		 $turno=$datos_buscar['turno'];
		 
		$consulta_buscar="SELECT * FROM prof WHERE ci_prof='$ci_prof'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
	
	  	 $datos_buscar=mysql_fetch_array($resultado_buscar);
		   $nom_prof=$datos_buscar['nom_prof'];
	  }
		 break;
		 
		 }
		else{
			
			$id_curso="";
		 $ci_prof="";
		 $nac_prof="";
		 $nom_prof="";
		 $grado="";
		 $sec="";
		 $turno="";
		 $peri="";
			
		?>
        
        	
<script>
            alert('Código curso no registrado...!!!');
            </script>
            <?php
		}
		break;
	  
	  case "Actualizar": //caso Actualizar
	  
	  $consulta_buscar="SELECT * FROM curso WHERE cod_curso='$cod_curso'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
	   $nom_prof=strtoupper($nom_prof);
        $conexion=conectarse_escuela();
		$consulta="update curso set ci_prof='$ci_prof'
		                   where cod_curso='$cod_curso'";
		$resultado= mysql_query($consulta,$conexion);
		$total= mysql_affected_rows($conexion);
		 ?>
        <script>
            alert('Los datos fueron actualizados con exito...!!!');
            </script>
            <?php
		 
		 
		 }
		else{
			
			 $id_rep="";
		    $nom_rep="";
		    $dir_rep="";
		    $tlf_rep="";
			
		?>
        <script>
            alert('Cedula No Registrada...!!!');
            </script>
            <?php
		}
		break;
		
	  case "Eliminar": // caso borrar
	  
	  //3. se establece la intrucción sql
	  
	  $consulta_buscar="SELECT * FROM curso WHERE cod_curso='$cod_curso'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
		  
		   $conexion=conectarse_escuela();
		   $consulta="delete from curso where cod_curso='$cod_curso'";
		   $resultado= mysql_query($consulta,$conexion);
		   $id_curso="";
		     $cod_curso="";
		     $nac_prof="";
		     $ci_prof="";
		     $nom_prof="";
		     $grado="";
		     $sec="";
			 $turno="";
		     $peri="";
		   ?>
           <script>
            alert('El curso fue eliminado con exito...!!!');
            </script>
            <?php
		   
		 }
		else{
		
		?>
        <script>
            alert('Cedula No Registrada...!!!');
            </script>
            <?php
		}
	  break;
	 
	  case "Limpiar": // caso limpiar
	  
	  //campos del formulario
	  
	  $id_curso="";
		     $cod_curso="";
		     $nac_prof="";
		     $ci_prof="";
		     $nom_prof="";
		     $grado="";
		     $sec="";
			 $turno="";
		     $peri="";
	  break;
	  
	  
	  case "Generar": // caso generar Cod_curso
	  
	  if(empty($peri)){
			?>
<script>
            alert('Debe llenar el campo Periodo para poder generar el codigo del curso');
            </script>
            <?php
			$button="";
		  break;
			}
	  //campos del formulario
	  
	  $cod_curso=$grado.$sec.$peri;
	  break;
	  
	  }
	  
	  
	  
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>REGISTRAR CURSO</title>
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
  
  <form id="form1" name="form1" method="post" action="registrar_curso.php">
  <div class="caja" align="center" >
  <font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
    REGISTRAR CURSO 
    </font>
</div>
    
    
    
    
    
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr bgcolor="#F3F3F3">
      <td width="110" height="33" align="left">Codigo Curso:</td>
      <td colspan="5" align="left" bgcolor="#E9E9E9"><input name="cod_curso" type="text" id="cod_curso" value="<?php echo $cod_curso;?>" size="20" maxlength="12" readonly="readonly" />
        <input type="submit" name="button" id="button" value="Generar" /></td>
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
         
      <td height="36" align="left">C&eacute;dula Maestro:</td>
      <td colspan="5" align="left">
      <select name="nac_prof" size="1" id="nac_prof">
        <option value=" "></option>
        <option value="V-" <?php if ($nac_prof=='V-') {echo "selected='selected'"; }?>>V-</option>
        <option value="E-" <?php if ($nac_prof=='E-') {echo "selected='selected'"; }?>>E-</option>
      </select>
      <input name="ci_prof" type="text" id="ci_prof" value="<?php echo $ci_prof;?>" maxlength="8" size="20" />
      <input name="retirado" type="hidden" id="retirado" value="<?php echo $retirado;?>" maxlength="8" size="20" />
        <input type="submit" name="button" id="button" value="Consultar" /></td>
    </tr>
    <tr bgcolor="#F3F3F3">
      <td height="34" align="left">Nombre Maestro:</td>
      <td colspan="5" align="left" bgcolor="#E9E9E9">
      <input name="nom_prof" type="text" id="nom_prof" value="<?php echo $nom_prof;?>" size="50" maxlength="80" readonly="readonly" /></td>
    </tr>
    <tr>
      <td height="32" align="left">Grado:</td>
      <td width="63" align="left">
        <select name="grado" size="1" id="grado">
          <option value=" "></option>
          <option value="1"<?php if ($grado=='1') {echo "selected='selected'"; }?>>1ro</option>
          <option value="2"<?php if ($grado=='2') {echo "selected='selected'"; }?>>2do</option>
          <option value="3"<?php if ($grado=='3') {echo "selected='selected'"; }?>>3ro</option>
          <option value="4"<?php if ($grado=='4') {echo "selected='selected'"; }?>>4to</option>
          <option value="5"<?php if ($grado=='5') {echo "selected='selected'"; }?>>5to</option>
          <option value="6"<?php if ($grado=='6') {echo "selected='selected'"; }?>>6to</option>
        </select></td>
      <td width="60" align="left">Secci&oacute;n:</td>
      <td width="80" align="left"><label for="sec"></label>
        <select name="sec" size="1" id="sec">
        <option value=" "></option>
          <option value="A"<?php if ($sec=='A') {echo "selected='selected'"; }?>>A</option>
          <option value="B"<?php if ($sec=='B') {echo "selected='selected'"; }?>>B</option>
        </select></td>
      <td width="44" align="left">Turno:</td>
       <td width="204" align="left"><select name="turno" size="1" id="turno">
       <option value="         "></option>
        <option value="M"<?php if ($sec=='A') {echo "selected='selected'"; }if ($turno=='M') {echo "selected='selected'"; }?>>Ma&ntilde;ana</option>
        <option value="T"<?php if ($sec=='B') {echo "selected='selected'"; }if ($turno=='T') {echo "selected='selected'"; }?>>Tarde</option>
      </select></td>
    </tr>
    <tr bgcolor="#F3F3F3">
      <td height="34" align="left">Periodo Escolar:</td>
      <td colspan="5" align="left" bgcolor="#E9E9E9">
      <input name="peri" type="text" id="peri" value="<?php echo $peri;?>" size="50" maxlength="50" /></td>
    </tr>
    <tr>
      <td height="49" colspan="6" align="center">
      <input type="submit" name="button" id="button" value="Registrar" />&nbsp;
    <input type="submit" name="button" id="button" value="Buscar" />&nbsp;
    <input type="submit" name="button" id="button" value="Actualizar" />&nbsp;
    <input type="submit" name="button" id="button" value="Eliminar" />&nbsp;
    <input type="submit" name="button" id="button" value="Limpiar" />&nbsp;</td>
      </tr>
    <tr>
      <td colspan="6" align="center" bgcolor="#E9E9E9"><strong>Nota: Verifique los datos ante de pulsar uno de los botones</strong></strong></td>
    </tr>
    </table>
   
   
</form>

</center>
</body>
</html>
