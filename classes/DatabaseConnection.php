<?php
/**
 * Clase para manejo seguro de conexiones a base de datos
 * Compatible con PHP 4.x/5.x
 * 
 * @author Sistema Escuela Guaricha - Mejorado
 * @version 2.0
 */
class DatabaseConnection {
    
    private $host;
    private $username;
    private $password;
    private $database;
    private $connection;
    private $connected;
    
    /**
     * Constructor de la clase
     */
    function DatabaseConnection($host = 'localhost', $username = 'root', $password = '1234', $database = 'escuela_guaricha') {
        $this->host = $host;
        $this->username = $username;
        $this->password = $password;
        $this->database = $database;
        $this->connected = false;
        $this->connection = null;
    }
    
    /**
     * Establece la conexión con la base de datos
     * @return boolean true si la conexión es exitosa
     */
    function connect() {
        if ($this->connected && $this->connection) {
            return true;
        }
        
        $this->connection = mysql_connect($this->host, $this->username, $this->password);
        
        if (!$this->connection) {
            $this->logError("Error de conexión al servidor: " . mysql_error());
            return false;
        }
        
        $database_selected = mysql_select_db($this->database, $this->connection);
        
        if (!$database_selected) {
            $this->logError("Error de conexión a la base de datos: " . mysql_error());
            return false;
        }
        
        // Establecer charset para evitar problemas de codificación
        mysql_query("SET NAMES 'latin1'", $this->connection);
        
        $this->connected = true;
        return true;
    }
    
    /**
     * Ejecuta una consulta de forma segura
     * @param string $query La consulta SQL
     * @return resource|false El resultado de la consulta
     */
    function query($query) {
        if (!$this->connect()) {
            return false;
        }
        
        $result = mysql_query($query, $this->connection);
        
        if (!$result) {
            $this->logError("Error en consulta: " . mysql_error() . " - Query: " . $query);
            return false;
        }
        
        return $result;
    }
    
    /**
     * Escapa caracteres especiales para prevenir SQL injection
     * @param string $string La cadena a escapar
     * @return string La cadena escapada
     */
    function escapeString($string) {
        if (!$this->connect()) {
            return addslashes($string); // Fallback si no hay conexión
        }
        
        return mysql_real_escape_string($string, $this->connection);
    }
    
    /**
     * Obtiene el número de filas de un resultado
     * @param resource $result El resultado de la consulta
     * @return int El número de filas
     */
    function numRows($result) {
        if (!$result) {
            return 0;
        }
        return mysql_num_rows($result);
    }
    
    /**
     * Obtiene una fila como array asociativo
     * @param resource $result El resultado de la consulta
     * @return array|false La fila como array asociativo
     */
    function fetchArray($result) {
        if (!$result) {
            return false;
        }
        return mysql_fetch_array($result);
    }
    
    /**
     * Obtiene el número de filas afectadas por la última operación
     * @return int El número de filas afectadas
     */
    function affectedRows() {
        if (!$this->connection) {
            return 0;
        }
        return mysql_affected_rows($this->connection);
    }
    
    /**
     * Obtiene el último ID insertado
     * @return int El último ID insertado
     */
    function insertId() {
        if (!$this->connection) {
            return 0;
        }
        return mysql_insert_id($this->connection);
    }
    
    /**
     * Cierra la conexión a la base de datos
     */
    function close() {
        if ($this->connection && $this->connected) {
            mysql_close($this->connection);
            $this->connected = false;
            $this->connection = null;
        }
    }
    
    /**
     * Obtiene la conexión actual (para compatibilidad con código existente)
     * @return resource La conexión a la base de datos
     */
    function getConnection() {
        if ($this->connect()) {
            return $this->connection;
        }
        return false;
    }
    
    /**
     * Registra errores en un archivo de log
     * @param string $message El mensaje de error
     */
    private function logError($message) {
        $timestamp = date('Y-m-d H:i:s');
        $log_message = "[$timestamp] $message\n";
        
        // Crear directorio de logs si no existe
        $log_dir = dirname(__FILE__) . '/../logs';
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        $log_file = $log_dir . '/database_errors.log';
        file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Destructor - cierra la conexión automáticamente
     */
    function __destruct() {
        $this->close();
    }
}

/**
 * Función global para mantener compatibilidad con código existente
 * @return DatabaseConnection Una instancia de la conexión a la base de datos
 */
function conectarse_escuela() {
    static $db_instance = null;
    
    if ($db_instance === null) {
        $db_instance = new DatabaseConnection();
    }
    
    return $db_instance;
}
?>