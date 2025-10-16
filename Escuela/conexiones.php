<?php
/////////////////////////////////LIBRERIAS EN LOCAL /////////////////////////
function conectarse_escuela() {
	   $coneccion = mysql_connect("localhost", "root", "1234");
     if (! $coneccion) {
            echo "Fallo la Coneccion con El Servidor ";
            exit;
      }
     $basedato = mysql_select_db("escuela_guaricha",$coneccion);
     if (!$basedato) {
             echo "Fallo La conecion con la Base de Datos";
             exit;
       }
       return $coneccion;
}
return $coneccion;

  //******************************************




 //Convierte fecha de mysql a normal
  function cambiaf_a_normal($fecha){
    ereg( "([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2})", $fecha, $mifecha);
    $lafecha=$mifecha[3]."/".$mifecha[2]."/".$mifecha[1];
    return $lafecha;
  }


  //Convierte fecha de normal a mysql
  function cambiaf_a_mysql($fecha){
    ereg( "([0-9]{1,2})/([0-9]{1,2})/([0-9]{2,4})", $fecha, $mifecha);
    $lafecha=$mifecha[3]."-".$mifecha[2]."-".$mifecha[1];
    return $lafecha;
  }
  
  //funcion para calcular edad
function edad($fecha)
{


list($ano, $mes, $dia) = explode("-", $fecha);
$ano_dif = date("Y") - $ano;
$mes_dif = date("m") - $mes;
$dia_dif = date("d") - $dia;
if ($dia_dif < 0 || $mes_dif < 0)
$ano_dif--;
$edad_real = $ano_dif;
return $edad_real;
}

//******************************************
// Funcion retonar la diferencia en dias de dos fechas
function restaFechas($dFecIni, $dFecFin)
{
$dFecIni = str_replace("-", "", $dFecIni);
$dFecIni = str_replace("/", "", $dFecIni);
$dFecFin = str_replace("-", "", $dFecFin);
$dFecFin = str_replace("/", "", $dFecFin);
ereg("([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})", $dFecIni, $aFecIni);
ereg("([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})", $dFecFin, $aFecFin);
$date1 = mktime(0, 0, 0, $aFecIni[2], $aFecIni[1], $aFecIni[3]);
$date2 = mktime(0, 0, 0, $aFecFin[2], $aFecFin[1], $aFecFin[3]);
return round(($date2 - $date1) / (60 * 60 * 24));
}

  //funcion para calcular edad
function hora()
{

//CALCULAR LA HORA DE ENTRADA 
date_default_timezone_set("America/Caracas" ) ;
$tiempo = getdate(time());
$dia = $tiempo['wday'];
$dia_mes=$tiempo['mday'];
$mes = $tiempo['mon'];
$year = $tiempo['year'];


$hora= $tiempo['hours'];

if ($hora>12){
	$formato="pm";
	$hora=$hora-12;
} else if ($hora<12) {
	$formato="am";
} else{
	$formato="m";
	}


if (strlen($hora)==1){
	$hora="0".$hora;
	
}

$minutos = $tiempo['minutes'];
if (strlen($minutos)==1){$minutos="0".$minutos;}

$segundos = $tiempo['seconds']; 
if (strlen($segundos)==1){$segundos="0".$segundos;}

$hora_actual= $hora.":".$minutos.":".$segundos." ".$formato;



return $hora_actual;
}


function hora_limite()
{

//CALCULAR LA HORA DE LIMITE 
date_default_timezone_set("America/Caracas" ) ;
$tiempo = getdate(time());
$dia = $tiempo['wday'];
$dia_mes=$tiempo['mday'];
$mes = $tiempo['mon'];
$year = $tiempo['year'];



$hora= $tiempo['hours'];
$minutos = $tiempo['minutes']+20;
if($minutos >60){
	$minutos=$minutos-60;
	$hora=$hora+1;
	}

/*if ($hora>12){
	$formato="pm";
	$hora=$hora-12;
} else if ($hora<12) {
	$formato="am";
} else{
	$formato="m";
	}
*/

if (strlen($hora)==1){
	$hora="0".$hora;
}

if (strlen($minutos)==1){$minutos="0".$minutos;}
$segundos = $tiempo['seconds']; 
if (strlen($segundos)==1){$segundos="0".$segundos;}
$hora_limite= $hora.":".$minutos.":".$segundos;
return $hora_limite;
}

function hora_act()
{

//CALCULAR LA HORA DE LIMITE 
date_default_timezone_set("America/Caracas" ) ;
$tiempo = getdate(time());
$dia = $tiempo['wday'];
$dia_mes=$tiempo['mday'];
$mes = $tiempo['mon'];
$year = $tiempo['year'];

$hora= $tiempo['hours'];
$minutos = $tiempo['minutes'];


/*if ($hora>12){
	$formato="pm";
	$hora=$hora-12;
} else if ($hora<12) {
	$formato="am";
} else{
	$formato="m";
	}
*/

if (strlen($hora)==1){
	$hora="0".$hora;
}

if (strlen($minutos)==1){$minutos="0".$minutos;}
$segundos = $tiempo['seconds']; 
if (strlen($segundos)==1){$segundos="0".$segundos;}
$hora_act= $hora.":".$minutos.":".$segundos;
return $hora_act;
}

?>

