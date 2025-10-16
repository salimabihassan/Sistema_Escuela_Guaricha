<?php

 ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Menu Escuela Estadal &quot;La Guaricha&quot;</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />


<link rel="stylesheet" type="text/css" href="menu/menu_intranet.css" />
<style type="text/css">
body {
	background-image: url();
}
</style>
</head>
<body >

<table width="1100px" border="0" align="center" cellpadding="2" cellspacing="2">
  <tr>
    <td height="600">


<!--cintillo-->
<div class="caja" align="center">
<img src="imagenes/cintillo.jpg" width="100%"  />
</div>
<!--fin cintillo-->

<!--Menu-->
<div class="caja" align="center">

<ul class="menu">
	<li><a class="inicio" href="menu.php" > Inicio</a></li>
	<li>
		<a  class="registrar"  >Registrar </a>
		<ul>
			<li><a class="documentos" href="registrar_representantes.php" target="cuerpo">Representante</a></li>
			<li><a class="documentos" href="registrar_alumnos.php" target="cuerpo">Alumno</a></li>
            <li><a class="documentos" href="act_alumno.php" target="cuerpo">Act. Datos Alumno</a></li>
            <li><a class="documentos" href="registrar_Prof.php" target="cuerpo">Profesor ó Usuario</a></li>
			<li><a class="documentos" href="registrar_curso.php" target="cuerpo">Curso</a></li>
          
		</ul>
	</li>
	<li>
    <a  class="procesos" >Procesos</a>
    <ul>
			<li><a class="documentos" href="registrar_inscripcion.php" target="cuerpo">Inscripción</a></li>
			<li><a class="documentos" href="registrar_Promocion.php" target="cuerpo">Promoción</a></li>
			<li><a class="documentos" href="registrar_retiro_alumnos.php" target="cuerpo">Retiro del Alumno</a></li>
			
		</ul>
	<li>
    <a class="ver" >Consultas</a>
    <ul>
    		<li><a class="documentos" href="consulta_rep_ci.php" target="cuerpo">Representante</a>
			<li><a class="documentos" href="censo_rep_def.php" target="cuerpo">Censo Representante</a>
            <li><a class="documentos" href="consulta_alumno_grado.php" target="cuerpo">Alumnos por Grado</a></li>
			<li><a class="documentos" href="consulta_alumno_rep.php" target="cuerpo">Alumnos por Repr</a></li>
            <li><a class="documentos" href="consulta_alumno_ci.php" target="cuerpo">Alumnos por Cédula</a></li>
            <li><a class="documentos" href="consulta_curso.php" target="cuerpo">Cursos</a></li>
            <li><a class="documentos" href="consulta_prof_ci.php" target="cuerpo">Profesor por Cédula</a></li>
            <li><a class="documentos" href="consulta_promocion_codcurso.php" target="cuerpo">Promociones por Curso </a></li>
            <li><a class="documentos" href="consulta_retiros_periodo.php" target="cuerpo">Retiros por Periodo</a></li>
            <li><a class="documentos" href="constancia_estudio1.php" target="cuerpo">Constancia de Estudios</a></li>
			
		</ul>
        </li>
	<li>
    <a class="administrar" >Papelera de reciclaje</a>
    <ul>
    <li><a class="documentos" href="papelera_rep.php" target="cuerpo">Representante</a>
    <li><a class="documentos" href="papelera_alumno.php" target="cuerpo">Alumno</a>
    <li><a class="documentos" href="papelera_PROF.php" target="cuerpo">Profesor</a>
    </li>
    </ul>

<li>
    <a class="mantenimiento" >Mantenimiento</a>
    <ul>
    <li><a class="documentos" href="Cambio_nivel.php" target="cuerpo">Nivel de usuario</a>
    
    </li>
    </ul>
    <li>
    <a class="cerrar_sesion" href="index.php" target="_top">Cerrar Sesión</a>
    </li>
    
</ul>



</div>
<!--fin Menu-->

<!--cuerpo-->
<div  class="caja_cuerpo" align="center" >
<iframe src="inicio.php"  name="cuerpo" width="100%" marginwidth="0" height="600px" marginheight="0" scrolling="Auto" frameborder="0" hspace="0" vspace="0" id="cuerpo" ></iframe>
</div>
<!--fin cuerpo-->

<!--Pie de Pagina-->
<div class="caja" align="center">
<font class="sombra">
Escuela Estadal &quot;La Guaricha&quot;. Todos los Derechos Reservados.
</font>
</div>
<!--fin Pie de Pagina-->

</td>
  </tr>
</table>
</body>
</html>