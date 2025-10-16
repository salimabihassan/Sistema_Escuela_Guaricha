<?php
/**
 * Clase de utilidades para el sistema escolar
 * Compatible con PHP 4.x/5.x
 * 
 * @author Sistema Escuela Guaricha - Mejorado
 * @version 2.0
 */
class Utils {
    
    /**
     * Convierte fecha de formato MySQL (YYYY-MM-DD) a formato normal (DD/MM/YYYY)
     * @param string $fecha Fecha en formato MySQL
     * @return string Fecha en formato normal
     */
    function convertirFechaMysqlANormal($fecha) {
        if (empty($fecha) || $fecha == '0000-00-00') {
            return '';
        }
        
        if (preg_match("/([0-9]{2,4})-([0-9]{1,2})-([0-9]{1,2})/", $fecha, $matches)) {
            return sprintf("%02d/%02d/%04d", $matches[3], $matches[2], $matches[1]);
        }
        
        return $fecha;
    }
    
    /**
     * Convierte fecha de formato normal (DD/MM/YYYY) a formato MySQL (YYYY-MM-DD)
     * @param string $fecha Fecha en formato normal
     * @return string Fecha en formato MySQL
     */
    function convertirFechaNormalAMysql($fecha) {
        if (empty($fecha)) {
            return '0000-00-00';
        }
        
        if (preg_match("/([0-9]{1,2})\/([0-9]{1,2})\/([0-9]{2,4})/", $fecha, $matches)) {
            return sprintf("%04d-%02d-%02d", $matches[3], $matches[2], $matches[1]);
        }
        
        return '0000-00-00';
    }
    
    /**
     * Calcula la edad basada en la fecha de nacimiento
     * @param string $fechaNacimiento Fecha de nacimiento en formato MySQL
     * @return int La edad calculada
     */
    function calcularEdad($fechaNacimiento) {
        if (empty($fechaNacimiento) || $fechaNacimiento == '0000-00-00') {
            return 0;
        }
        
        $fecha_partes = explode("-", $fechaNacimiento);
        if (count($fecha_partes) != 3) {
            return 0;
        }
        
        $ano_nacimiento = intval($fecha_partes[0]);
        $mes_nacimiento = intval($fecha_partes[1]);
        $dia_nacimiento = intval($fecha_partes[2]);
        
        $ano_actual = intval(date("Y"));
        $mes_actual = intval(date("m"));
        $dia_actual = intval(date("d"));
        
        $edad = $ano_actual - $ano_nacimiento;
        
        // Ajustar si aún no ha cumplido años este año
        if ($mes_actual < $mes_nacimiento || 
            ($mes_actual == $mes_nacimiento && $dia_actual < $dia_nacimiento)) {
            $edad--;
        }
        
        return $edad >= 0 ? $edad : 0;
    }
    
    /**
     * Calcula la diferencia en días entre dos fechas
     * @param string $fechaInicio Fecha de inicio
     * @param string $fechaFin Fecha de fin
     * @return int Diferencia en días
     */
    function calcularDiferenciaDias($fechaInicio, $fechaFin) {
        $fechaInicio = str_replace(array("-", "/"), "", $fechaInicio);
        $fechaFin = str_replace(array("-", "/"), "", $fechaFin);
        
        if (preg_match("/([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})/", $fechaInicio, $matchesInicio) &&
            preg_match("/([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})/", $fechaFin, $matchesFin)) {
            
            $timestamp1 = mktime(0, 0, 0, $matchesInicio[2], $matchesInicio[1], $matchesInicio[3]);
            $timestamp2 = mktime(0, 0, 0, $matchesFin[2], $matchesFin[1], $matchesFin[3]);
            
            return round(($timestamp2 - $timestamp1) / (60 * 60 * 24));
        }
        
        return 0;
    }
    
    /**
     * Obtiene la hora actual formateada
     * @param boolean $formato12horas Si usar formato de 12 horas
     * @return string La hora actual formateada
     */
    function obtenerHoraActual($formato12horas = true) {
        date_default_timezone_set("America/Caracas");
        
        $hora = intval(date('H'));
        $minutos = date('i');
        $segundos = date('s');
        
        if ($formato12horas) {
            $sufijo = 'am';
            
            if ($hora > 12) {
                $sufijo = 'pm';
                $hora = $hora - 12;
            } elseif ($hora == 12) {
                $sufijo = 'pm';
            } elseif ($hora == 0) {
                $hora = 12;
            }
            
            return sprintf("%02d:%s:%s %s", $hora, $minutos, $segundos, $sufijo);
        } else {
            return sprintf("%02d:%s:%s", $hora, $minutos, $segundos);
        }
    }
    
    /**
     * Sanitiza una cadena para prevenir XSS
     * @param string $input La cadena a sanitizar
     * @return string La cadena sanitizada
     */
    function sanitizarInput($input) {
        if (is_array($input)) {
            $output = array();
            foreach ($input as $key => $value) {
                $output[$key] = $this->sanitizarInput($value);
            }
            return $output;
        }
        
        // Remover espacios en blanco al inicio y final
        $input = trim($input);
        
        // Convertir caracteres especiales a entidades HTML
        $input = htmlspecialchars($input, ENT_QUOTES, 'ISO-8859-1');
        
        return $input;
    }
    
    /**
     * Valida si una cadena contiene solo números
     * @param string $input La cadena a validar
     * @return boolean true si es numérica
     */
    function esNumerico($input) {
        return is_numeric($input) && preg_match('/^[0-9]+$/', $input);
    }
    
    /**
     * Valida formato de cédula venezolana
     * @param string $nacionalidad V- o E-
     * @param string $cedula Número de cédula
     * @return boolean true si el formato es válido
     */
    function validarCedula($nacionalidad, $cedula) {
        if (empty($nacionalidad) || empty($cedula)) {
            return false;
        }
        
        if (!in_array($nacionalidad, array('V-', 'E-'))) {
            return false;
        }
        
        if (!$this->esNumerico($cedula)) {
            return false;
        }
        
        $cedula_num = intval($cedula);
        return ($cedula_num >= 1000000 && $cedula_num <= 99999999);
    }
    
    /**
     * Valida formato de fecha DD/MM/YYYY
     * @param string $fecha La fecha a validar
     * @return boolean true si el formato es válido
     */
    function validarFecha($fecha) {
        if (empty($fecha)) {
            return false;
        }
        
        if (!preg_match("/^([0-9]{1,2})\/([0-9]{1,2})\/([0-9]{4})$/", $fecha, $matches)) {
            return false;
        }
        
        $dia = intval($matches[1]);
        $mes = intval($matches[2]);
        $ano = intval($matches[3]);
        
        return checkdate($mes, $dia, $ano);
    }
    
    /**
     * Valida que una cadena no esté vacía
     * @param string $input La cadena a validar
     * @return boolean true si no está vacía
     */
    function validarNoVacio($input) {
        return !empty(trim($input));
    }
    
    /**
     * Valida longitud de cadena
     * @param string $input La cadena a validar
     * @param int $minLength Longitud mínima
     * @param int $maxLength Longitud máxima
     * @return boolean true si la longitud es válida
     */
    function validarLongitud($input, $minLength = 1, $maxLength = 255) {
        $length = strlen(trim($input));
        return ($length >= $minLength && $length <= $maxLength);
    }
    
    /**
     * Genera un mensaje de alerta JavaScript
     * @param string $mensaje El mensaje a mostrar
     * @return string El código JavaScript para la alerta
     */
    function generarAlerta($mensaje) {
        $mensaje_escapado = addslashes($mensaje);
        return "<script>alert('$mensaje_escapado');</script>";
    }
    
    /**
     * Redirige usando JavaScript
     * @param string $url La URL de destino
     * @return string El código JavaScript para redireccionar
     */
    function redirigir($url) {
        $url_escapada = addslashes($url);
        return "<script>window.location.href='$url_escapada';</script>";
    }
    
    /**
     * Convierte texto a mayúsculas y limpia espacios
     * @param string $texto El texto a procesar
     * @return string El texto procesado
     */
    function limpiarTexto($texto) {
        return strtoupper(trim($texto));
    }
}

/**
 * Función global para obtener instancia de Utils (patrón Singleton)
 * @return Utils Una instancia de la clase Utils
 */
function obtener_utils() {
    static $utils_instance = null;
    
    if ($utils_instance === null) {
        $utils_instance = new Utils();
    }
    
    return $utils_instance;
}

// Funciones globales para mantener compatibilidad con código existente
function cambiaf_a_normal($fecha) {
    $utils = obtener_utils();
    return $utils->convertirFechaMysqlANormal($fecha);
}

function cambiaf_a_mysql($fecha) {
    $utils = obtener_utils();
    return $utils->convertirFechaNormalAMysql($fecha);
}

function edad($fecha) {
    $utils = obtener_utils();
    return $utils->calcularEdad($fecha);
}

function restaFechas($fechaInicio, $fechaFin) {
    $utils = obtener_utils();
    return $utils->calcularDiferenciaDias($fechaInicio, $fechaFin);
}

function hora() {
    $utils = obtener_utils();
    return $utils->obtenerHoraActual(true);
}

function hora_limite() {
    $utils = obtener_utils();
    // Funcionalidad similar a la original pero mejorada
    date_default_timezone_set("America/Caracas");
    $timestamp_limite = time() + (20 * 60); // 20 minutos
    return date("H:i:s", $timestamp_limite);
}

function hora_act() {
    $utils = obtener_utils();
    return $utils->obtenerHoraActual(false);
}
?>