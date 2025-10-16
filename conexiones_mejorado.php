<?php
/**
 * Archivo de conexiones mejorado
 * Mantiene compatibilidad con el código existente pero con mejoras
 * Compatible con PHP 4.x/5.x
 * 
 * @author Sistema Escuela Guaricha - Mejorado
 * @version 2.0
 */

// Incluir las nuevas clases si están disponibles
if (file_exists(dirname(__FILE__) . '/classes/DatabaseConnection.php')) {
    require_once(dirname(__FILE__) . '/classes/DatabaseConnection.php');
}

if (file_exists(dirname(__FILE__) . '/classes/Utils.php')) {
    require_once(dirname(__FILE__) . '/classes/Utils.php');
}

/////////////////////////////////LIBRERIAS EN LOCAL /////////////////////////

/**
 * Función mejorada de conexión a la base de datos
 * Ahora usa la clase DatabaseConnection si está disponible
 */
function conectarse_escuela() {
    // Si existe la clase nueva, usarla
    if (class_exists('DatabaseConnection')) {
        static $db_instance = null;
        
        if ($db_instance === null) {
            $db_instance = new DatabaseConnection();
        }
        
        // Retornar la conexión tradicional para compatibilidad
        return $db_instance->getConnection();
    }
    
    // Código original mejorado con manejo de errores
    static $conexion_global = null;
    
    if ($conexion_global !== null) {
        return $conexion_global;
    }
    
    $conexion_global = mysql_connect("localhost", "root", "1234");
    
    if (!$conexion_global) {
        error_log("Error de conexión MySQL: " . mysql_error());
        die("Error: No se pudo conectar al servidor de base de datos. Contacte al administrador.");
    }
    
    $basedato = mysql_select_db("escuela_guaricha", $conexion_global);
    
    if (!$basedato) {
        error_log("Error seleccionando BD: " . mysql_error());
        die("Error: No se pudo conectar a la base de datos. Contacte al administrador.");
    }
    
    // Establecer charset para evitar problemas de codificación
    mysql_query("SET NAMES 'latin1'", $conexion_global);
    
    return $conexion_global;
}

//******************************************

/**
 * Convierte fecha de mysql a normal - VERSIÓN MEJORADA
 * Ahora usa expresiones regulares más seguras
 */
function cambiaf_a_normal($fecha) {
    if (function_exists('obtener_utils')) {
        $utils = obtener_utils();
        return $utils->convertirFechaMysqlANormal($fecha);
    }
    
    // Código original mejorado
    if (empty($fecha) || $fecha == '0000-00-00') {
        return '';
    }
    
    if (preg_match("/([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2})/", $fecha, $mifecha)) {
        return sprintf("%02d/%02d/%04d", $mifecha[3], $mifecha[2], $mifecha[1]);
    }
    
    return $fecha;
}

/**
 * Convierte fecha de normal a mysql - VERSIÓN MEJORADA
 */
function cambiaf_a_mysql($fecha) {
    if (function_exists('obtener_utils')) {
        $utils = obtener_utils();
        return $utils->convertirFechaNormalAMysql($fecha);
    }
    
    // Código original mejorado
    if (empty($fecha)) {
        return '0000-00-00';
    }
    
    if (preg_match("/([0-9]{1,2})\/([0-9]{1,2})\/([0-9]{2,4})/", $fecha, $mifecha)) {
        return sprintf("%04d-%02d-%02d", $mifecha[3], $mifecha[2], $mifecha[1]);
    }
    
    return '0000-00-00';
}

/**
 * Función para calcular edad - VERSIÓN MEJORADA
 */
function edad($fecha) {
    if (function_exists('obtener_utils')) {
        $utils = obtener_utils();
        return $utils->calcularEdad($fecha);
    }
    
    // Código original mejorado
    if (empty($fecha) || $fecha == '0000-00-00') {
        return 0;
    }
    
    $fecha_partes = explode("-", $fecha);
    if (count($fecha_partes) != 3) {
        return 0;
    }
    
    $ano = intval($fecha_partes[0]);
    $mes = intval($fecha_partes[1]);
    $dia = intval($fecha_partes[2]);
    
    $ano_actual = intval(date("Y"));
    $mes_actual = intval(date("m"));
    $dia_actual = intval(date("d"));
    
    $edad_calculada = $ano_actual - $ano;
    
    if ($mes_actual < $mes || ($mes_actual == $mes && $dia_actual < $dia)) {
        $edad_calculada--;
    }
    
    return $edad_calculada >= 0 ? $edad_calculada : 0;
}

//******************************************
// Función para retornar la diferencia en días de dos fechas - MEJORADA
function restaFechas($dFecIni, $dFecFin) {
    if (function_exists('obtener_utils')) {
        $utils = obtener_utils();
        return $utils->calcularDiferenciaDias($dFecIni, $dFecFin);
    }
    
    // Código original mejorado
    $dFecIni = str_replace(array("-", "/"), "", $dFecIni);
    $dFecFin = str_replace(array("-", "/"), "", $dFecFin);
    
    if (preg_match("/([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})/", $dFecIni, $aFecIni) &&
        preg_match("/([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})/", $dFecFin, $aFecFin)) {
        
        $date1 = mktime(0, 0, 0, $aFecIni[2], $aFecIni[1], $aFecIni[3]);
        $date2 = mktime(0, 0, 0, $aFecFin[2], $aFecFin[1], $aFecFin[3]);
        
        return round(($date2 - $date1) / (60 * 60 * 24));
    }
    
    return 0;
}

/**
 * Función para calcular hora actual - MEJORADA
 */
function hora() {
    if (function_exists('obtener_utils')) {
        $utils = obtener_utils();
        return $utils->obtenerHoraActual(true);
    }
    
    // Código original mejorado
    date_default_timezone_set("America/Caracas");
    
    $hora = intval(date('H'));
    $minutos = date('i');
    $segundos = date('s');
    
    $formato = "am";
    
    if ($hora > 12) {
        $formato = "pm";
        $hora = $hora - 12;
    } elseif ($hora == 12) {
        $formato = "pm";
    } elseif ($hora == 0) {
        $hora = 12;
    }
    
    return sprintf("%02d:%s:%s %s", $hora, $minutos, $segundos, $formato);
}

/**
 * Función para calcular hora límite - MEJORADA
 */
function hora_limite() {
    date_default_timezone_set("America/Caracas");
    
    $timestamp_limite = time() + (20 * 60); // 20 minutos
    return date("H:i:s", $timestamp_limite);
}

/**
 * Función para hora actual en formato 24h - MEJORADA
 */
function hora_act() {
    if (function_exists('obtener_utils')) {
        $utils = obtener_utils();
        return $utils->obtenerHoraActual(false);
    }
    
    date_default_timezone_set("America/Caracas");
    return date("H:i:s");
}

/**
 * Nueva función: Escapar strings para prevenir SQL injection
 */
function escapar_string($string, $conexion = null) {
    if ($conexion === null) {
        $conexion = conectarse_escuela();
    }
    
    if (function_exists('mysql_real_escape_string')) {
        return mysql_real_escape_string($string, $conexion);
    } else {
        return addslashes($string); // Fallback
    }
}

/**
 * Nueva función: Sanitizar entrada para prevenir XSS
 */
function sanitizar_entrada($input) {
    if (is_array($input)) {
        $output = array();
        foreach ($input as $key => $value) {
            $output[$key] = sanitizar_entrada($value);
        }
        return $output;
    }
    
    $input = trim($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'ISO-8859-1');
    
    return $input;
}

/**
 * Nueva función: Validar entrada numérica
 */
function validar_numerico($input) {
    return is_numeric($input) && preg_match('/^[0-9]+$/', $input);
}

/**
 * Nueva función: Generar alerta JavaScript segura
 */
function generar_alerta($mensaje) {
    $mensaje_escapado = addslashes($mensaje);
    return "<script>alert('$mensaje_escapado');</script>";
}

/**
 * Nueva función: Log de errores mejorado
 */
function log_error($mensaje, $archivo = 'sistema') {
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] $mensaje\n";
    
    $log_dir = dirname(__FILE__) . '/logs';
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    $log_file = $log_dir . '/' . $archivo . '_' . date('Y-m-d') . '.log';
    file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
}
?>