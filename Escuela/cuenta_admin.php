
<?php
include("conexiones.php");



//******************************************
echo $txtcedula=$_POST['txtcedula'];
echo $txtnombre_apellido=$_POST['txtnombre_apellido'];
echo $txtunidad=$_POST['txtunidad'];
//******************************************
echo  $txtusuario=$_POST['txtusuario'];
echo  $txtclave=$_POST['txtclave'];
echo  $txtconfirma=$_POST['txtconfirma'];
echo  $txtemail=$_POST['txtemail'];
echo  $txtpregunta=strtoupper($_POST['txtpregunta']);
echo  $txtrespuesta=strtoupper($_POST['txtrespuesta']);
echo  $nac_prof=trim($_POST['nac_prof']);
 echo $nac_usu=trim($_POST['nac_usu']);
 
echo  $cmdAccion=$_POST['btnboton']; 


// EN CASO QUE SE REALICE UNA OPERACION

if($cmdAccion=='Registrarse')
	{
	

    // 1. CONECTAR CON EL MYSQL
	$txtclave=md5($txtclave);
    $coneccion = conectarse_escuela();
	echo nac_usu.$nac_usu;
   echo $consulta_grabar = "insert into usuarios
	(clave,
	 usuario,
	 nombre_apellido,
	 cedula,
	 nivel,
	 pregunta,
    respuesta,
	email,
	status,
	nac_usu) values
	('$txtclave'
	 ,'$txtusuario',
	 '$txtnombre_apellido'
	 ,'$txtcedula',
	 '0',
	 '$txtpregunta',
	 '$txtrespuesta',
	 '$txtemail',
	 'desconectado','$nac_usu')";
	 $resultado_grabar = mysql_query($consulta_grabar,$coneccion);

	 //*****Iniciar la sesion con el Usuario Registrado**************
	 $coneccion = conectarse_escuela();
	 $consulta_sesion= "select * from usuarios where usuario='$txtusuario' and clave='$txtclave'";
	 $resultado_sesion= mysql_query($consulta_sesion,$coneccion);
	 $total_sesion= mysql_num_rows($resultado_sesion);
	 if($total_sesion>0)
		{
		$datos_sesion= mysql_fetch_array($resultado_sesion);
		
		 echo "<script>";
		 echo "alert(\"Cuenta creada exitosamente BIENVENIDO " .$datos_sesion["nombre_apellido"] . "  Ingrese Usuario y Contraseña \");";
		 echo "window.location.href = 'index.php';";
		 echo "</script>";
		  
		  }
		$cmdAccion="Limpiar";
	}


//*************************************************
if ($cmdAccion=='Buscar')
   {
		$coneccion = conectarse_escuela();
		$consulta_intranet="select * from usuarios where cedula = '".$txtcedula."';";
		$resultado_intranet= mysql_query($consulta_intranet, $coneccion);
		$usuarios_encontrado= mysql_num_rows($resultado_intranet);
   	    if ($usuarios_encontrado > 0)
		  {
			  $cmdAccion='Limpiar';
		  ?> 
	      <script>
              alert('Usted ya posee una cuenta...\n  siga las instrucciones recordar  Clave...!!!');
	       </script>  
    	<?php 
	     }
   
	   else
         {
			$coneccion = conectarse_escuela();
			$consulta_prof="select * from prof where nac_prof='$nac_prof' and ci_prof = '$txtcedula'";
			$resultado_prof = mysql_query($consulta_prof,$coneccion);
			$total_prof= mysql_num_rows($resultado_prof);
     		if ($total_prof >= 1)
	  	   	 {
			    $datos_prof=mysql_fetch_array($resultado_prof);
		   		$txtnombre_apellido=$datos_prof['nom_prof'];
				echo $nac_usu=$datos_prof['nac_prof'];
		        $bloquear="readonly"."="."'readonly'";
             }
	  	    else
	  	      {
			    $cmdAccion='Limpiar';
		        ?> 
                  <script>
                    alert('Usted no ha sido Registrado, debe ponerse en contacto con el administrador del sistema para que lo agrege como usuario ');
	               </script> 
                <?php 
	          }
	  }
 }


//*************************************************
if($cmdAccion=='Limpiar')
	{
 	 //echo 'Aqui las instrucciones para Limpiar';
	$txtcedula='';
	$txtnombre_apellido='';
	$txtunidad='';
	$txtusuario='';
	$txtclave='';
	$txtconfirma ='';
	$txtemail	='';
	$txtpregunta='';
	$txtrespuesta='';
   }

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Administrador de Cuentas</title>

<script language="javascript" type="text/javascript">
<!--
function validar_cedula(formulario)
{
  // Comprobación de cedula
  if(formulario.txtcedula.value == '')
  {
	alert('Ingrese Cédula');
    formulario.txtcedula.focus();
    return false;
  }
  if ((formulario.nac_prof.value.length<2))
	{
            //entonces (no es numero) devuelvo el valor cadena vacia
			alert('Selecione nacionalidad');
    		formulario.nac_prof.focus();
    		return false;
      }
	if ((formulario.txtcedula.value.length<5)||(formulario.txtcedula.value.length>8))
	{
            //entonces (no es numero) devuelvo el valor cadena vacia
			alert('Número Cédula no Valido');
    		formulario.txtcedula.focus();
    		return false;
      }
return true; 
}
</script>

<script>
function validar_carga(formulario)
{
	if(formulario.txtcedula.value == '')
  {
	alert('Ingrese Cédula');
    formulario.txtcedula.focus();
    return false;
  }
  
  
  
  
  
if(formulario.txtusuario.value == '')
  {
	alert('Ingrese su Usuario');
    formulario.txtusuario.focus();
    return false;
  }

if(formulario.txtclave.value == '')
  {
	alert('Ingrese su Clave');
    formulario.txtclave.focus();
    return false;
  }
if(formulario.txtconfirma.value != formulario.txtclave.value)
  {
	alert('La Clave de confirmacion es distinta...!!!');
    formulario.txtconfirma.focus();
    return false;
  }
  
  if (/^\w+([\.\-\_]?\w+)*@\w+([\.-]?\w+)*(\.\D{2,4})+$/.test(formulario.txtemail.value)){

} else {
	alert("La dirección de email es incorrecta.");
	formulario.txtemail.focus();
return (false);
}
  
if(formulario.txtpregunta.value == '')
  {
	alert('Datos Requerido: Pregunta Secreta');
    formulario.txtpregunta.focus();
    return false;
  }

if(formulario.txtrespuesta.value == '')
  {
	alert('Datos Requerido: Respuesta Secreta');
    formulario.txtrespuesta.focus();
    return false;
  }
return true;
}
</script>

<script>
function validar_Solo_Numeros(e) { 

    tecla = (document.all) ? e.keyCode : e.which; 
    if (tecla==8) return true; 
	patron =/\d/; 
    te = String.fromCharCode(tecla); 
    return patron.test(te);
} 


</script>

<style type="text/css">
<!--
div {
border: 1px solid #CCC;
-moz-border-radius: 15px;
-webkit-border-radius: 15px;
padding: 10px;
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
	color: #333;
	text-decoration: none;
}
a:visited {
	text-decoration: none;
	color: #333;
}
a:hover {
	text-decoration: none;
	color: #333;
}
a:active {
	text-decoration: none;
	color: #003;
}
-->
</style></head>

<body>

<table width="700" border="0" align="center" cellpadding="0">
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><div align="center" >
   <!--Aqui el primer Formulario-->
   <form action="cuenta_admin.php" method="post" enctype="multipart/form-data"  name="frmbuscar" onSubmit="return validar_cedula(this)" >

      <table width="642" border="0" align="center" cellpadding="0">
        <tr>
          <td height="34" colspan="2" align="center" bgcolor="#B4ECFE">
          <font size="+1" color="#000099"><strong>Datos Personales</strong></font>
          </td>
        </tr>
        <tr>
          <td height="31" colspan="2" align="center" bgcolor="#B4ECFE"><strong><font color="#000099">Introduzca el Numero de Cédula y presione el Boton Buscar</font></strong></td>
        </tr>
        <tr>
          <td width="122">Cedula </td>
          <td width="514"><select name="nac_prof" size="1" id="nac_prof">
            <option value=" "></option>
            <option value="V-" <?php if ($nac_prof=='V-') {echo "selected='selected'"; }?>>V-</option>
            <option value="E-" <?php if ($nac_prof=='E-') {echo "selected='selected'"; }?>>E-</option>
          </select>
          <input name="txtcedula" type="text" id="txtcedula"  value="<?php echo $txtcedula; ?>" size="20" maxlength="9" onKeyPress="return validar_Solo_Numeros(event)" <?php echo $bloquear; ?> />
          <?php if ($cmdAccion!='Buscar')
		  {
		  ?>
            <input type="submit" name="btnboton" id="btnboton" value="Buscar" />
           <?php
		   }
		   else
		   {
		   ?>
           <?php
		   }
		   ?>
            <input name="nac_usu" type="hidden" id="nac_usu"  value="<?php echo $nac_usu; ?>" size="20" maxlength="9" /></td>
        </tr>
        <tr>
         <?php if ( !empty($txtcedula))
		  {
		  ?>
        
          <td>Nombre y Apellido:</td>
          <td><input name="txtnombre_apellido" type="text" id="txtnombre_apellido" value="<?php echo $txtnombre_apellido; ?>" size="60" readonly="readonly" /></td>
        </tr>
        <tr>
          
          <?php }
		  ?> 
          
          
          
        </tr>
        </table>
         <?php if ( !empty($txtcedula))
		  {
		  ?>
        
        
      </form>
         <!--Fin del primer Formulario-->
        <br />
        
         <!--Aqui el Segundo Formulario-->
        <form action="cuenta_admin.php" target="_top" method="post" enctype="multipart/form-data"  name="frmcarga" onSubmit="return validar_carga(this)" >

        <table width="645" border="0" cellpadding="0">
        <tr>
          <td height="34" colspan="2" align="center" bgcolor="#B4ECFE">
          <font size="+1" color="#000099"><strong>Datos de Registro</strong></font>
          </td>
        </tr>
        <tr>
          <td width="187">Login:</td>
          <td width="435"><input name="txtusuario" type="text" id="txtusuario" value="<?php echo $txtusuario; ?>" />
            <input name="txtcedula" type="hidden" id="txtcedula"  value="<?php echo $txtcedula; ?>" size="20" maxlength="9" onKeyPress="return validar_Solo_Numeros(event)" /></td>
        </tr>
        <tr>
          <td>Contraseña:</td>
          <td><input name="txtclave" type="password" id="txtclave" value="<?php echo $txtclave; ?>" />
            <input name="txtnombre_apellido" type="hidden" id="txtnombre_apellido" value="<?php echo $txtnombre_apellido; ?>" size="60" readonly="readonly" /></td>
        </tr>
        <tr>
          <td>Confirma Contraseña:  </td>
          <td>
          <input name="txtconfirma" type="password" id="txtconfirma" value="<?php echo $txtconfirma; ?>" />
          
          <input name="txtunidad" type="hidden" id="txtunidad" value="<?php echo $txtunidad; ?>" size="60" readonly="readonly" /></td>
        </tr>
        <tr>
          <td>Correo Electronico:</td>
          <td><input name="txtemail" type="text" id="txtemail" value="<?php echo $txtemail; ?>" size="60" /></td>
        </tr>
        <tr>
          <td>Pregunta Secreta:</td>
          <td><input name="txtpregunta" type="text" id="txtpregunta" value="<?php echo $txtpregunta; ?>" size="60" /></td>
        </tr>
        <tr>
          <td>Respuesta:</td>
          <td><input name="txtrespuesta" type="text" id="txtrespuesta" value="<?php echo $txtrespuesta; ?>" size="60" /></td>
        </tr>
        <tr>
          <td height="37" colspan="2" align="center"><input type="submit" name="btnboton" id="btnboton" value="Registrarse" /></td>
        </tr>
        <tr>
          <td colspan="2" align="center">&nbsp;</td>
        </tr>
      </table>
      </form>
      
      <p align="center"><strong>Nota:</strong> El sistema distingue entre Mayúsculas y   Minúsculas</p>
       <?php }
		  ?> 
          
       <!--Fin del Segundo Formulario-->
    </div>
    </td>
  </tr>
</table>
 <p align="center">
 
  
  <a href="index.php" target="_top">
<strong>[ <font color="#000099">Volver</font> ]</strong></a>

 </p>

</body>
</html>