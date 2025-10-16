<?php
/**
 * Controlador para el manejo de operaciones de alumnos
 * Compatible con PHP 4.x/5.x con mejoras de seguridad
 * 
 * @author Sistema Escuela Guaricha - Mejorado
 * @version 2.0
 */

// Incluir dependencias
require_once(dirname(__FILE__) . '/DatabaseConnection.php');
require_once(dirname(__FILE__) . '/Utils.php');

class AlumnoController {
    
    private $db;
    private $utils;
    private $errores;
    private $mensajes;
    
    /**
     * Constructor de la clase
     */
    function AlumnoController() {
        $this->db = new DatabaseConnection();
        $this->utils = new Utils();
        $this->errores = array();
        $this->mensajes = array();
    }
    
    /**
     * Valida los datos de entrada del alumno
     * @param array $datos Los datos del alumno
     * @return boolean true si los datos son válidos
     */
    function validarDatosAlumno($datos) {
        $this->errores = array();
        
        // Validar cédula
        if (empty($datos['ci_alu'])) {
            $this->errores[] = 'Debe escribir la Cédula del alumno, este campo no puede estar vacío.';
        } elseif (!$this->utils->validarCedula($datos['nac_alu'], $datos['ci_alu'])) {
            $this->errores[] = 'El formato de la cédula no es válido.';
        }
        
        // Validar nombre
        if (!$this->utils->validarNoVacio($datos['nom_alu'])) {
            $this->errores[] = 'Debe escribir el nombre del alumno.';
        } elseif (!$this->utils->validarLongitud($datos['nom_alu'], 2, 80)) {
            $this->errores[] = 'El nombre debe tener entre 2 y 80 caracteres.';
        }
        
        // Validar fecha de nacimiento
        if (!$this->utils->validarNoVacio($datos['fecha_nac'])) {
            $this->errores[] = 'Debe escribir la fecha de nacimiento.';
        } elseif (!$this->utils->validarFecha($datos['fecha_nac'])) {
            $this->errores[] = 'El formato de la fecha de nacimiento no es válido (DD/MM/YYYY).';
        }
        
        // Validar edad
        if (!$this->utils->validarNoVacio($datos['edad'])) {
            $this->errores[] = 'Debe escribir la edad del alumno.';
        } elseif (!$this->utils->esNumerico($datos['edad'])) {
            $this->errores[] = 'La edad debe ser un número válido.';
        } elseif (intval($datos['edad']) < 3 || intval($datos['edad']) > 25) {
            $this->errores[] = 'La edad debe estar entre 3 y 25 años.';
        }
        
        // Validar lugar de nacimiento
        if (!$this->utils->validarNoVacio($datos['lugar_nac'])) {
            $this->errores[] = 'Debe escribir el lugar de nacimiento del alumno.';
        } elseif (!$this->utils->validarLongitud($datos['lugar_nac'], 2, 50)) {
            $this->errores[] = 'El lugar de nacimiento debe tener entre 2 y 50 caracteres.';
        }
        
        // Validar dirección
        if (!$this->utils->validarNoVacio($datos['dir_alu'])) {
            $this->errores[] = 'Debe escribir la dirección de residencia del alumno.';
        } elseif (!$this->utils->validarLongitud($datos['dir_alu'], 10, 150)) {
            $this->errores[] = 'La dirección debe tener entre 10 y 150 caracteres.';
        }
        
        // Validar sexo
        if (empty($datos['sexo']) || !in_array($datos['sexo'], array('M', 'F'))) {
            $this->errores[] = 'Debe seleccionar una opción válida de sexo.';
        }
        
        return empty($this->errores);
    }
    
    /**
     * Sanitiza los datos de entrada
     * @param array $datos Los datos a sanitizar
     * @return array Los datos sanitizados
     */
    function sanitizarDatos($datos) {
        $datos_limpios = array();
        
        // Sanitizar campos de texto
        $campos_texto = array('ci_alu', 'nac_alu', 'nom_alu', 'fecha_nac', 'edad', 
                             'lugar_nac', 'dir_alu', 'sexo', 'id_alu');
        
        foreach ($campos_texto as $campo) {
            if (isset($datos[$campo])) {
                $datos_limpios[$campo] = $this->utils->sanitizarInput($datos[$campo]);
                
                // Escapar para base de datos
                $datos_limpios[$campo] = $this->db->escapeString($datos_limpios[$campo]);
            }
        }
        
        // Procesos especiales
        if (isset($datos_limpios['nom_alu'])) {
            $datos_limpios['nom_alu'] = $this->utils->limpiarTexto($datos_limpios['nom_alu']);
        }
        
        if (isset($datos_limpios['lugar_nac'])) {
            $datos_limpios['lugar_nac'] = $this->utils->limpiarTexto($datos_limpios['lugar_nac']);
        }
        
        if (isset($datos_limpios['dir_alu'])) {
            $datos_limpios['dir_alu'] = $this->utils->limpiarTexto($datos_limpios['dir_alu']);
        }
        
        // Convertir fecha a formato MySQL
        if (isset($datos_limpios['fecha_nac'])) {
            $datos_limpios['fecha_nac_mysql'] = $this->utils->convertirFechaNormalAMysql($datos_limpios['fecha_nac']);
        }
        
        return $datos_limpios;
    }
    
    /**
     * Consulta un alumno por cédula
     * @param string $nac_alu Nacionalidad
     * @param string $ci_alu Número de cédula
     * @return array|false Los datos del alumno o false si no se encuentra
     */
    function consultarAlumno($nac_alu, $ci_alu) {
        // Sanitizar parámetros
        $nac_alu = $this->db->escapeString($nac_alu);
        $ci_alu = $this->db->escapeString($ci_alu);
        
        // Construir consulta
        if (!empty($nac_alu)) {
            $consulta = "SELECT * FROM alumno WHERE ci_alu='$ci_alu' AND nac_alu='$nac_alu'";
        } else {
            $consulta = "SELECT * FROM alumno WHERE ci_alu='$ci_alu'";
        }
        
        $resultado = $this->db->query($consulta);
        
        if (!$resultado) {
            $this->errores[] = 'Error al consultar la base de datos.';
            return false;
        }
        
        if ($this->db->numRows($resultado) > 0) {
            $datos = $this->db->fetchArray($resultado);
            
            // Verificar si no está eliminado
            if ($datos['borrado'] == 0) {
                // Convertir fecha para mostrar
                $datos['fecha_nac_display'] = $this->utils->convertirFechaMysqlANormal($datos['fecha_nac']);
                // Recalcular edad por si acaso
                $datos['edad_calculada'] = $this->utils->calcularEdad($datos['fecha_nac']);
                
                return $datos;
            } else {
                $this->errores[] = 'Esta Cédula del Alumno fue eliminada de la Base de Datos. Para recuperarla vaya a la Papelera de Reciclaje.';
                return false;
            }
        } else {
            $this->errores[] = 'Este N° de cédula no está registrado en el sistema.';
            return false;
        }
    }
    
    /**
     * Actualiza los datos de un alumno
     * @param array $datos Los datos del alumno
     * @return boolean true si la actualización es exitosa
     */
    function actualizarAlumno($datos) {
        // Validar datos
        if (!$this->validarDatosAlumno($datos)) {
            return false;
        }
        
        // Sanitizar datos
        $datos_limpios = $this->sanitizarDatos($datos);
        
        // Verificar que el alumno existe
        $consulta_verificar = "SELECT * FROM alumno WHERE id_alu='{$datos_limpios['id_alu']}'";
        $resultado_verificar = $this->db->query($consulta_verificar);
        
        if (!$resultado_verificar || $this->db->numRows($resultado_verificar) == 0) {
            $this->errores[] = 'El alumno no existe en la base de datos.';
            return false;
        }
        
        // Construir consulta de actualización
        $consulta = "UPDATE alumno SET 
                     ci_alu='{$datos_limpios['ci_alu']}',
                     nac_alu='{$datos_limpios['nac_alu']}', 
                     nom_alu='{$datos_limpios['nom_alu']}',
                     fecha_nac='{$datos_limpios['fecha_nac_mysql']}',
                     edad='{$datos_limpios['edad']}',
                     lugar_nac='{$datos_limpios['lugar_nac']}',
                     dir_alu='{$datos_limpios['dir_alu']}',
                     sexo='{$datos_limpios['sexo']}'
                     WHERE id_alu='{$datos_limpios['id_alu']}'";
        
        $resultado = $this->db->query($consulta);
        
        if ($resultado && $this->db->affectedRows() > 0) {
            $this->mensajes[] = 'Los datos fueron actualizados con éxito.';
            return true;
        } else {
            $this->errores[] = 'Error al actualizar los datos del alumno.';
            return false;
        }
    }
    
    /**
     * Elimina (marca como borrado) un alumno
     * @param string $id_alu ID del alumno
     * @return boolean true si la eliminación es exitosa
     */
    function eliminarAlumno($id_alu) {
        // Sanitizar parámetro
        $id_alu = $this->db->escapeString($id_alu);
        
        // Verificar que el alumno existe y no está eliminado
        $consulta_verificar = "SELECT * FROM alumno WHERE id_alu='$id_alu'";
        $resultado_verificar = $this->db->query($consulta_verificar);
        
        if (!$resultado_verificar || $this->db->numRows($resultado_verificar) == 0) {
            $this->errores[] = 'El alumno no existe en la base de datos.';
            return false;
        }
        
        $datos_alumno = $this->db->fetchArray($resultado_verificar);
        
        if ($datos_alumno['borrado'] == 1) {
            $this->errores[] = 'El alumno ya había sido eliminado.';
            return false;
        }
        
        // Realizar eliminación lógica
        $consulta = "UPDATE alumno SET borrado='1' WHERE id_alu='$id_alu'";
        $resultado = $this->db->query($consulta);
        
        if ($resultado && $this->db->affectedRows() > 0) {
            $this->mensajes[] = 'El alumno fue eliminado con éxito.';
            return true;
        } else {
            $this->errores[] = 'Error al eliminar el alumno.';
            return false;
        }
    }
    
    /**
     * Obtiene los errores acumulados
     * @return array Array de errores
     */
    function obtenerErrores() {
        return $this->errores;
    }
    
    /**
     * Obtiene los mensajes de éxito
     * @return array Array de mensajes
     */
    function obtenerMensajes() {
        return $this->mensajes;
    }
    
    /**
     * Verifica si hay errores
     * @return boolean true si hay errores
     */
    function hayErrores() {
        return !empty($this->errores);
    }
    
    /**
     * Genera alertas JavaScript para errores y mensajes
     * @return string Código JavaScript con las alertas
     */
    function generarAlertas() {
        $alertas = '';
        
        // Mostrar errores
        foreach ($this->errores as $error) {
            $alertas .= $this->utils->generarAlerta($error);
        }
        
        // Mostrar mensajes de éxito
        foreach ($this->mensajes as $mensaje) {
            $alertas .= $this->utils->generarAlerta($mensaje);
        }
        
        return $alertas;
    }
    
    /**
     * Limpia errores y mensajes
     */
    function limpiarMensajes() {
        $this->errores = array();
        $this->mensajes = array();
    }
    
    /**
     * Destructor - cierra conexiones
     */
    function __destruct() {
        if ($this->db) {
            $this->db->close();
        }
    }
}
?>