<?php
include ("conexiones.php");
$conexion=conectarse_escuela();

$cod_curso=($_POST['cod_curso']);?>&nbsp;<?php
$nac_alu=($_POST['nac_alu']);?>&nbsp;<?php
$ci_alu=$_POST['ci_alu'];?>&nbsp;<?php
$nom_alu=($_POST['nom_alu']);?>&nbsp;<?php
$nac_rep=$_POST['nac_rep'];?>&nbsp;<?php
$ci_rep=$_POST['ci_rep'];?>&nbsp;<?php
$nom_rep=$_POST['nom_rep'];?>&nbsp;<?php
$nac_prof=$_POST['nac_prof'];?>&nbsp;<?php
$ci_prof=$_POST['ci_prof'];?>&nbsp;<?php
$consulta_prof=$_POST['consulta_prof'];?>&nbsp;<?php 
$nom_prof=$_POST['nom_prof'];?>&nbsp;<?php
$button=$_POST['button'];?>&nbsp;<?php
$grado=$_POST['grado'];?>&nbsp;<?php
$sec=$_POST['sec'];?>&nbsp;<?php
$turno=$_POST['turno'];?>&nbsp;<?php
$peri=$_POST['peri'];?>&nbsp;<?php
$n_alu_curso=$_POST['n_alu_curso'];?>&nbsp;<?php
$total_buscar=$_POST['total_buscar'];?>&nbsp;<?php
$total_buscar2=$_POST['total_buscar2'];?>&nbsp;<?php
$total_curso=$_POST['total_curso'];?>&nbsp;<?php
$total_prof=$_POST['total_prof'];?>&nbsp;<?php
$total_insc=$_POST['total_insc'];?>&nbsp;<?php
$fecha_insc=$_POST['fecha_insc'];?>&nbsp;<?php
$fecha_insc=date("d/m/Y");
$cod_curso_act=$_POST['cod_curso_act'];?>&nbsp;<?php
 $id_insc=$_POST['id_insc'];?>&nbsp;<?php 

switch ($button) {



case "Buscar": //caso buscar
	  
	  //validar datos
	 
	 
	 	 if(empty($ci_alu)){
	     ?><script>
            alert('Debe escribir la cédula del alumno');
            </script>
            <?php
			$button="";
		  break;
			}
			
	  //3. se establece la intrucción sql
	  
	  
	  $consulta_buscar="SELECT * FROM alumno WHERE ci_alu='$ci_alu' and nac_alu='$nac_alu'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar>0){
	
	  	 $datos_buscar=mysql_fetch_array($resultado_buscar);
		  
		 $nom_alu=$datos_buscar['nom_alu'];
		 $ci_rep=$datos_buscar['nac_rep'].$datos_buscar['ci_rep'];
		 $ci_rep2=$datos_buscar['ci_rep'];
		 
		$consulta_buscar="SELECT * FROM rep WHERE ci_rep='$ci_rep2'";
	  $resultado_buscar=mysql_query($consulta_buscar,$conexion);
	  $total_buscar2=mysql_num_rows($resultado_buscar);
	  
	  if ($total_buscar2>0){
	
	  	 $datos_buscar=mysql_fetch_array($resultado_buscar);
		   $nom_rep=$datos_buscar['nom_rep'];
	  }
		 break;
		 
		 }
		else{
			$nom_alu="";
		?>
        <script>
            alert('Cédula del alumno no registrado...!!!');
            </script>
            <?php
		}
		break;
		
		
		
		
		
		 case "Consultar": //caso buscar
	   if(empty($cod_curso)){
			?><script>
            alert('Debe escribir el código del curso, recordando que el 1er digito es el grado, luego Sección y el el periodo.(Ej.: 1A2012-2013)');
            </script>
            <?php
			$button="";
		  break;
			}
			
	  //3. se establece la intrucción sql
	  $consulta_curso="SELECT * FROM curso WHERE cod_curso='$cod_curso'";
	  $resultado_curso=mysql_query($consulta_curso,$conexion);
	  $total_curso=mysql_num_rows($resultado_curso);
	  
	  if ($total_curso>0){
	   $datos_curso=mysql_fetch_array($resultado_curso);
		 $grado=$datos_curso['grado'];
		 $sec=$datos_curso['sec'];
		 $turno=$datos_curso['turno'];
		 $peri=$datos_curso['periodo_escolar'];
		 $n_alu_curso=$datos_curso['n_alu_curso'];
		 $ci_prof=$datos_curso['nac_prof'].$datos_curso['ci_prof'];
		 $ci_prof2=$datos_curso['ci_prof'];
		 $consulta_prof="SELECT * FROM prof WHERE ci_prof='$ci_prof2'";
	     $resultado_prof=mysql_query($consulta_prof,$conexion);
	     $total_prof=mysql_num_rows($resultado_prof);
	  
	     if ($total_prof>0){
	
	  	 $datos_prof=mysql_fetch_array($resultado_prof);
		 $nom_prof=$datos_prof['nom_prof'];
	     break;
		 }
		 }
		 else{
		  ?><script>
          alert('Codigo curso no registrado');
          </script><?php
	      $button="";
	      break;
		  }
		break;
	 
		    case "Registrar o Buscar": //caso insertar
	  
	  
	 //validar datos
	
	if(empty($cod_curso) and (empty($n_alu_curso))){
	  ?><script>
      alert('Debe escribir el código del curso y oprimir el boton consultar');
      </script><?php
	  $button="";
	  break;
	  }
	 if(empty($ci_prof)){
	  ?><script>
            alert('Debe escribir el código del curso y oprimir el boton consultar');
            </script>
     <?php
	$button="";
	 break;
	}
    
	if(empty($grado)){
	  ?><script>
            alert('Debe escribir el código del curso y oprimir el boton consultar');
            </script>
     <?php
	$button="";
	 break;
	}
	if(empty($sec)){
	  ?><script>
            alert('Debe escribir el código del curso y oprimir el boton consultar');
            </script>
     <?php
	$button="";
	 break;
	}
	if(empty($turno)){
	  ?><script>
      alert('Debe escribir el código del curso y oprimir el boton consultar');
      </script><?php
	  $button="";
	  break;
	  }
	if(empty($peri)){
	  ?><script>
      alert('Debe escribir el código del curso y oprimir el boton consultar');
      </script><?php
	  $button="";
	  break;
	  }
	
	$consulta_insc="SELECT * FROM inscripcion WHERE (ci_alu='$ci_alu') and (nac_alu='$nac_alu') and (peri='$peri')";
	  $resultado_insc=mysql_query($consulta_insc,$conexion);
	  $total_insc=mysql_num_rows($resultado_insc); 
	 
	  if ($total_insc==0){
	   $consulta_buscar3="SELECT * FROM curso WHERE cod_curso='$cod_curso'";
	   $resultado_buscar3=mysql_query($consulta_buscar3,$conexion);
	   $total_buscar3=mysql_num_rows($resultado_buscar3);
	   if ($total_buscar3>0){
		$consulta_buscar4="SELECT * FROM alumno WHERE ci_alu='$ci_alu' and nac_alu='$nac_alu'";
		$resultado_buscar4=mysql_query($consulta_buscar4,$conexion);
		$total_buscar4=mysql_num_rows($resultado_buscar4);
	    if ($total_buscar4>0){
		 $FechaMySQL = implode( '-', array_reverse( explode( '/', $fecha_insc ) ) ) ;
		 $sql_registrar2="insert into inscripcion(nac_alu,ci_alu,fecha_insc,cod_curso,peri) values 
		                                         ('$nac_alu','$ci_alu','$FechaMySQL','$cod_curso','$peri')";
         $resultado_registrar2=mysql_query($sql_registrar2,$conexion)
		 	                    or die("Problemas en el select".mysql_error());
         $n_alu_curso=$n_alu_curso+1;
		 $sql_registrar3="update curso set n_alu_curso='$n_alu_curso'
		                   where cod_curso='$cod_curso'";
         $resultado_registrar3=mysql_query($sql_registrar3,$conexion)
	                    or die("Problemas en el select".mysql_error());
         
		 $sql_buscar40="update alumno set grado='$grado',
                                        seccion='$sec',
										turno='$turno',
										cod_curso='$cod_curso',
										periodo='$peri'		 
		                   where ci_alu='$ci_alu'";
         $resultado_buscar40=mysql_query($sql_buscar40,$conexion)
	                    or die("Problemas en el select  ".mysql_error());
         
		 $datos_rep=mysql_fetch_array($resultado_buscar4);
		 $ci_rep=$datos_rep['ci_rep'];
		 $nac_rep=$datos_rep['nac_rep'];
		 $sql_act_rep="update rep set activo=1		 
		                   where ci_rep='$ci_rep' and nac='$nac_rep'";
         $resultado_act_rep=mysql_query($sql_act_rep,$conexion)
	                    or die("Problemas en el select  ".mysql_error());
         
		 
		 
		 
		 mysql_close($conexion);
		 ?>
		  <script>
           alert('La inscripcion fue almacenado con exito');
          </script>
         <?php
		 $button="";
	     break;
		}else{
	     ?>
		  <script>
           alert('La Cédula del Alumno no esta registrada...!!!');
          </script>
         <?php
	     $button="";
	     break;}
	    }else{
		 ?>
		  <script>
           alert('Codigo curso no registrada...!!!');
          </script>
         <?php
	     $button="";
	     break;}
	  }else{
	 ?><script>
     alert('Este este alumno ya fue inscrito en un curso en este periodo....!!!')
	 alert('Se mostrará los datos del curso donde esta inscrito el alumno, Si desea cambiarlo de grado o sección, coloque otro codigo curso y oprima el boton actualizar');
     </script>
     <?php
	 $button="";
	   $datos_curso=mysql_fetch_array($resultado_insc);
		 $cod_curso=$datos_curso['cod_curso'];
		 
		 $consulta_curso="SELECT * FROM curso WHERE cod_curso='$cod_curso'";
	     $resultado_curso=mysql_query($consulta_curso,$conexion);
	     $total_curso=mysql_num_rows($resultado_curso);
	    
	      $datos_curso=mysql_fetch_array($resultado_curso);
		  $cod_curso_act=$datos_curso['cod_curso'];
		  $grado=$datos_curso['grado'];
		  $sec=$datos_curso['sec'];
		  $turno=$datos_curso['turno'];
		  $peri=$datos_curso['periodo_escolar'];
		  $n_alu_curso=$datos_curso['n_alu_curso'];
		  $ci_prof=$datos_curso['nac_prof'].$datos_curso['ci_prof'];
		  $ci_prof2=$datos_curso['ci_prof'];
		  $consulta_prof="SELECT * FROM prof WHERE ci_prof='$ci_prof2'";
	      $resultado_prof=mysql_query($consulta_prof,$conexion);
	      $total_prof=mysql_num_rows($resultado_prof);
	      $datos_prof=mysql_fetch_array($resultado_prof);
		  $nom_prof=$datos_prof['nom_prof'];
	 
	 
	 
	 break;
	}
	



		    case "Actualizar": //caso insertar
	  
	  
	 //validar datos
	
	if(empty($cod_curso) and (empty($n_alu_curso))){
	  ?><script>
      alert('Debe escribir el código del curso y oprimir el boton consultar');
      </script><?php
	  $button="";
	  break;
	  }
	 if(empty($ci_prof)){
	  ?><script>
            alert('Debe escribir el código del curso y oprimir el boton consultar');
            </script>
     <?php
	$button="";
	 break;
	}
    
	if(empty($grado)){
	  ?><script>
            alert('Debe escribir el código del curso y oprimir el boton consultar');
            </script>
     <?php
	$button="";
	 break;
	}
	if(empty($sec)){
	  ?><script>
            alert('Debe escribir el código del curso y oprimir el boton consultar');
            </script>
     <?php
	$button="";
	 break;
	}
	if(empty($turno)){
	  ?><script>
      alert('Debe escribir el código del curso y oprimir el boton consultar');
      </script><?php
	  $button="";
	  break;
	  }
	if(empty($peri)){
	  ?><script>
      alert('Debe escribir el código del curso y oprimir el boton consultar');
      </script><?php
	  $button="";
	  break;
	  }
	
	$consulta_insc="SELECT * FROM inscripcion WHERE (ci_alu='$ci_alu') and (nac_alu='$nac_alu') and (peri='$peri')";
	  $resultado_insc=mysql_query($consulta_insc,$conexion);
	  $total_insc=mysql_num_rows($resultado_insc);
	  if ($total_insc>0){
		 
	   $consulta_buscar3="SELECT * FROM curso WHERE cod_curso='$cod_curso'";
	   $resultado_buscar3=mysql_query($consulta_buscar3,$conexion);
	   $total_buscar3=mysql_num_rows($resultado_buscar3);
	   if ($total_buscar3>0){
		  
		$consulta_buscar4="SELECT * FROM alumno WHERE ci_alu='$ci_alu' and nac_alu='$nac_alu'";
		$resultado_buscar4=mysql_query($consulta_buscar4,$conexion);
	    $total_buscar4=mysql_num_rows($resultado_buscar4);
	    if ($total_buscar4>0){
		 $FechaMySQL = implode( '-', array_reverse( explode( '/', $fecha_insc ) ) ) ;
	
		 $sql_registrar2="update inscripcion set fecha_insc='$FechaMySQL',
												  cod_curso='$cod_curso',
												  peri='$peri'
												  where (ci_alu='$ci_alu') and (nac_alu='$nac_alu') and (peri='$peri')";
         $resultado_registrar2=mysql_query($sql_registrar2,$conexion)
		 	                    or die("Problemas en el select".mysql_error());
         $n_alu_curso=$n_alu_curso+1;
		 $sql_registrar3="update curso set n_alu_curso='$n_alu_curso'
		                              where cod_curso='$cod_curso'";
         $resultado_registrar3=mysql_query($sql_registrar3,$conexion)
	                    or die("Problemas en el select".mysql_error());
      
	   $consulta_curso="SELECT * FROM curso WHERE cod_curso='$cod_curso_act'";
	     $resultado_curso=mysql_query($consulta_curso,$conexion);
	     $total_curso=mysql_num_rows($resultado_curso);
	    
	      $datos_curso=mysql_fetch_array($resultado_curso);
		  $n_alu_curso=$datos_curso['n_alu_curso'];
		  $n_alu_curso=$n_alu_curso-1;
		  $sql_registrar3="update curso set n_alu_curso='$n_alu_curso'
		                   where cod_curso='$cod_curso_act'";
         $resultado_registrar3=mysql_query($sql_registrar3,$conexion)
	                    or die("Problemas en el select".mysql_error());
		 
		 
		 $sql_buscar40="update alumno set grado='$grado',
                                        seccion='$sec',
										turno='$turno',
										cod_curso='$cod_curso',
										periodo='$peri'		 
		                   where ci_alu='$ci_alu'";
         $resultado_buscar40=mysql_query($sql_buscar40,$conexion)
	                    or die("Problemas en el select".mysql_error());
         
		 $datos_rep=mysql_fetch_array($resultado_buscar4);
		 $ci_rep=$datos_rep['ci_rep'];
		 $nac_rep=$datos_rep['nac_rep'];
		 $sql_act_rep="update rep set activo=1		 
		                   where ci_rep='$ci_rep' and nac='$nac_rep'";
         $resultado_act_rep=mysql_query($sql_act_rep,$conexion)
	                    or die("Problemas en el select  ".mysql_error());
         
         
		 
		 
		 
		 ?>
		  <script>
           alert('La actualización fue almacenado con exito');
          </script>
         <?php
		 $button="";
	     break;
		}else{
	     ?>
		  <script>
           alert('Cédula de alumno no registrada...!!!');
          </script>
         <?php
	     $button="";
	     break;}
	    }else{
		 ?>
		  <script>
           alert('Codigo curso no registrada...!!!');
          </script>
         <?php
	     $button="";
	     break;}
	  }else{
	 ?><script>
     alert('Este este alumno no ha sido inscrito en un curso en este periodo, y/o el curso no existe....!!!')
	 </script>
     <?php
	 $button="";
	 break;
	}
	
   case "Eliminar": //caso Eliminar inscripción
    
	
	$consulta_id="SELECT * FROM inscripcion WHERE (ci_alu='$ci_alu') and (nac_alu='$nac_alu') and (cod_curso='$cod_curso')";
	     $resultado_id=mysql_query($consulta_id,$conexion);
	     $total_id=mysql_num_rows($resultado_id);
	    
	      $datos_id=mysql_fetch_array($resultado_id);
		  $id_insc=$datos_id['id_insc'];
		  
	$consulta_insc="SELECT * FROM inscripcion WHERE id_insc='$id_insc'";
	  $resultado_insc=mysql_query($consulta_insc,$conexion);
	  $total_insc=mysql_num_rows($resultado_insc);
	 
	  if ($total_insc>0){
		 
	   $consulta_buscar3="SELECT * FROM curso WHERE cod_curso='$cod_curso'";
	   $resultado_buscar3=mysql_query($consulta_buscar3,$conexion);
	   $total_buscar3=mysql_num_rows($resultado_buscar3);
	   if ($total_buscar3>0){
		   		 $n_alu_curso=$n_alu_curso-1;
		 $sql_registrar3="update curso set n_alu_curso='$n_alu_curso'
		                              where cod_curso='$cod_curso'";
         $resultado_registrar3=mysql_query($sql_registrar3,$conexion)
	                    or die("Problemas en el select".mysql_error());
						
						
		$sql_eliminar="delete from inscripcion WHERE id_insc='$id_insc'";
          $resultado_eliminar=mysql_query($sql_eliminar,$conexion)
	                    or die("Problemas en el select".mysql_error());
						
						
        ?>
		  <script>
           alert('El registro se elimió con exito con exito');
          </script>
         <?php
		 $button="";
	     break;
		}else{
		 ?>
		  <script>
           alert('Codigo curso no registrada...!!!');
          </script>
         <?php
	     $button="";
	     break;}
	  }else{
	 ?><script>
     alert('Este este alumno no ha sido inscrito en un curso en este periodo, y/o el curso no existe....!!!')
	 </script>
     <?php
	 $button="";
	 break;
	}
	
 break;
    
	case "Limpiar":
	
	
	 $cod_curso_act="";
		  $grado="";
		  $sec="";
		  $turno="";
		  $peri="";
		  $n_alu_curso="";
		  $ci_prof="";
		  
		  $nom_prof="";
		  $nac_alu="";
		  $ci_alu="";
		  $nom_alu="";
		  $ci_rep="";
		  $nom_rep="";
		  $cod_curso="";
		  $total_buscar=0;
		  
	
	break;


}
	 ?> 


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>REGISTRAR INSCRIPCI&Oacute;N</title>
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
  
  

<form id="form1" name="form1" method="post" action="registrar_inscripcion.php">
 
   
   <center> <div class="caja">
<font class="sombra" color="#00366C" face="Arial Black, Gadget, sans-serif" size="5">
REGISTRAR INSCRIPCI&Oacute;N 
   </font>
</div></center>
    
    
    
    
    
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr align="left">
      <td height="26" colspan="4" bgcolor="#E9E9E9"><strong>INTRODUZCA LOS DATOS DEL ALUMNO: </strong></td>
      <td width="174" bgcolor="#E9E9E9">Fecha:<?php echo $fecha_insc;?><input name="fecha_insc" type="hidden" id="fecha_insc" value="<?php echo $fecha_insc;?>" maxlength="150" size="20" /></td>
      </tr>
    <tr align="left">
      <td width="83" height="16" bgcolor="#F9F9F9">C&eacute;dula:</td>
      <td width="61" bgcolor="#F9F9F9"><select name="nac_alu" size="1" id="nac_alu">
        <option value=" "></option>
        <option value="V-" <?php if ($nac_alu=='V-') {echo "selected='selected'"; }?>>V-</option>
        <option value="E-" <?php if ($nac_alu=='E-') {echo "selected='selected'"; }?>>E-</option>
      </select></td>
      <td width="131" bgcolor="#F9F9F9"><input name="ci_alu" type="text" id="ci_alu" value="<?php echo $ci_alu;?>" onKeyUp="return ValNumero(this);" maxlength="12" size="20" /></td>
      <td colspan="2" bgcolor="#F9F9F9"><input type="submit" name="button" id="button" value="Buscar" /></td>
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
         
      <td height="6" bgcolor="#E9E9E9">Nombre:</td>
      <td colspan="4" bgcolor="#E9E9E9"><strong><?php echo $nom_alu;?><input name="nom_alu" type="hidden" id="nom_alu" value="<?php echo $nom_alu;?>" maxlength="150" size="20" /></strong></td>
    </tr>
    
    </table>
    
    
    <p>
      <?php if ($total_buscar>0){ ?>
    </p>
    
    <table width="599" border="0" align="center" cellpadding="2" cellspacing="2">
    <tr>
      <td height="5" colspan="8" align="center"><strong>DATOS DEL REPRESENTANTE:</strong></td>
      </tr>
    <tr align="left" bgcolor="#E9E9E9">
      <td height="6">C&eacute;dula:</td>
      <td height="6" colspan="7"><input name="ci_rep" type="text" id="ci_rep"" value="<?php echo $ci_rep;?>" size="20" maxlength="12" readonly="readonly" /></td>
      </tr>
    <tr align="left">
      <td height="13">Nombre:</td>
      <td height="13" colspan="7"><strong><?php echo $nom_rep;?><input name="nom_rep" type="hidden" id="nom_rep" value="<?php echo $nom_rep;?>" maxlength="50" size="20" /></strong></td>
      </tr>
    <tr>
      <td height="14" colspan="8" align="center"><p>&nbsp;</p>
        <p><strong>DATOS DEL CURSO A INSCRIBIR</strong></p></td>
    </tr>
    <tr align="left" bgcolor="#E9E9E9">
      <td width="90" height="7">C&oacute;digo Curso:</td>
      <td colspan="2"><input name="cod_curso" type="text" id="cod_curso" value="<?php echo $cod_curso;?>" maxlength="11" size="20" /></td>
      <td colspan="2"><input type="submit" name="button" id="button" value="Consultar" /><input name="total_buscar" type="hidden" id="total_buscar" value="<?php echo $total_buscar;?>" maxlength="8" size="20" /><input name="cod_curso_act" type="hidden" id="cod_curso_act" value="<?php echo $cod_curso_act;?>" maxlength="20" size="20" /><input name="id_insc" type="hidden" id="id_insc" value="<?php echo $id_insc;?>" maxlength="20" size="20" /></td>
      <td colspan="2">N&uacute;mero de Alumno Curso:</td>
      <td width="83"><input name="n_alu_curso" type="text" id="n_alu_curso" onKeyUp="return ValNumero(this);" value="<?php echo $n_alu_curso;?>" size="4" maxlength="8" readonly="readonly" /></td>
      
    </tr>
    <tr align="left">
      <td height="7" bgcolor="#F9F9F9">Grado:</td>
      <td width="57" bgcolor="#F9F9F9"><input name="grado" type="text" id="grado" value="<?php echo $grado;?>" size="4" maxlength="4" readonly="readonly" /></td>
      <td width="57" bgcolor="#F9F9F9">Secci&oacute;n:</td>
      <td width="50" bgcolor="#F9F9F9"><input name="sec" type="text" id="sec" value="<?php echo $sec;?>" size="3" maxlength="3" readonly="readonly" /></td>
      <td width="44" bgcolor="#F9F9F9">Turno:</td>
      <td width="61" bgcolor="#F9F9F9"><input name="turno" type="text" id="turno" value="<?php echo $turno;?>" size="7" maxlength="7" readonly="readonly" /></td>
      <td width="107" bgcolor="#F9F9F9">Periodo Escolar:</td>
      <td bgcolor="#F9F9F9"><input name="peri" type="text" id="peri" value="<?php echo $peri;?>" size="10" maxlength="11" readonly="readonly" /></td>
    </tr>
    <tr align="left" bgcolor="#E9E9E9">
      <td height="16" bgcolor="#E9E9E9">C&eacute;dula Profesor:</td>
      <td colspan="7" bgcolor="#E9E9E9"><input name="ci_prof" type="text" id="ci_prof" value="<?php echo $ci_prof;?>" size="13" maxlength="11" readonly="readonly" /></td>
    </tr>
    <tr align="left" bgcolor="#E9E9E9">
      <td height="32" bgcolor="#FFFFFF">Nombre Profesor:</td>
      <td colspan="7" bgcolor="#FFFFFF"><input name="nom_prof" type="text" id="nom_prof" value="<?php echo $nom_prof;?>" size="80" maxlength="150" readonly="readonly" /></td>
      </tr>
    <tr>
      <td height="49" colspan="8" align="center" bgcolor="#E9E9E9">
        <input type="submit" name="button" id="button" value="Registrar o Buscar" />&nbsp;&nbsp;
        <input type="submit" name="button" id="button" value="Actualizar" />&nbsp;
        <input type="submit" name="button" id="button" value="Eliminar" />&nbsp;
        <input type="submit" name="button" id="button" value="Limpiar" />&nbsp;</td>
    </tr>
    <tr>
      <td colspan="8" align="center"><strong>Nota: Verifique los datos ante de pulsar uno de los botones</strong></strong></td>
    </tr>
    </table>

    
    
  </form>  
    
    
       
  <?php } ?>


</center>
</body>
</html>
