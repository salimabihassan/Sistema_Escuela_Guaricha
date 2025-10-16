# Sistema Escuela Guaricha - Versión Mejorada

## Descripción
Sistema de gestión escolar mejorado manteniendo compatibilidad con PHP 4.x/5.x pero con implementaciones modernas de seguridad, programación orientada a objetos, y mejores prácticas de desarrollo.

## Características Mejoradas

### 🔒 Seguridad
- **Prevención de SQL Injection**: Todas las consultas usan escapado de caracteres
- **Prevención de XSS**: Sanitización de datos de entrada y salida
- **Validación robusta**: Validación de tipos de datos y formatos
- **Logging de errores**: Sistema de registro de errores mejorado

### 🏗️ Arquitectura
- **Programación Orientada a Objetos**: Clases organizadas por responsabilidades
- **Separación de responsabilidades**: Lógica separada de la presentación
- **Patrón MVC básico**: Controladores para manejar la lógica de negocio
- **Reutilización de código**: Clases de utilidades y conexión centralizadas

### 🎨 Interface
- **CSS mejorado**: Diseño más moderno y responsive
- **Validación JavaScript**: Validación del lado del cliente
- **Mejor UX**: Mensajes de confirmación y alertas mejoradas
- **Accesibilidad**: Mejor estructura HTML y etiquetas semánticas

## Estructura del Proyecto Mejorado

```
Escuela/
├── classes/                    # Clases POO del sistema
│   ├── DatabaseConnection.php  # Manejo de conexiones a BD
│   ├── Utils.php              # Utilidades generales
│   └── AlumnoController.php   # Controlador de alumnos
├── logs/                      # Archivos de registro (se crea automáticamente)
├── act_alumno_mejorado.php    # Versión mejorada del sistema de alumnos
├── conexiones_mejorado.php    # Conexiones mejoradas con compatibilidad
└── [archivos originales...]   # Sistema original intacto
```

## Instalación y Configuración

### Prerrequisitos
- PHP 4.4+ o PHP 5.x (compatible hasta PHP 5.6)
- MySQL 4.1+ o MySQL 5.x
- Servidor web (Apache recomendado)

### Configuración de Base de Datos
1. Asegúrese de que la base de datos `escuela` existe
2. Verifique las credenciales en `classes/DatabaseConnection.php`:
   ```php
   // Configuración por defecto
   host: localhost
   usuario: root  
   contraseña: 1234
   base de datos: escuela
   ```

### Instalación
1. Copie todos los archivos mejorados al directorio del proyecto
2. Asegúrese de que el directorio tenga permisos de escritura para crear logs
3. Acceda a `act_alumno_mejorado.php` desde su navegador

## Principales Mejoras Implementadas

### Clase DatabaseConnection
- Manejo centralizado de conexiones
- Escapado automático de caracteres especiales  
- Logging de errores de base de datos
- Métodos reutilizables para operaciones comunes

### Clase Utils
- Funciones de validación robustas
- Manejo seguro de fechas
- Sanitización de datos
- Utilidades de formato

### Clase AlumnoController
- Lógica de negocio centralizada
- Validaciones completas
- Manejo de errores consistente
- Operaciones CRUD organizadas

### Mejoras en el Frontend
- CSS moderno con efectos visuales
- Validación JavaScript
- Mejor organización visual
- Mensajes de usuario mejorados

## Uso del Sistema Mejorado

### Consultar Alumno
1. Seleccione la nacionalidad (V- o E-)
2. Ingrese el número de cédula
3. Haga clic en "Consultar"
4. Los datos se cargarán automáticamente si el alumno existe

### Actualizar Datos
1. Consulte el alumno primero
2. Modifique los campos necesarios
3. Haga clic en "Actualizar"
4. Se validarán los datos antes de guardar

### Eliminar Alumno
1. Consulte el alumno
2. Haga clic en "Eliminar" 
3. Confirme la acción
4. El alumno se marca como eliminado (eliminación lógica)

## Validaciones Implementadas

### Datos del Alumno
- **Cédula**: Formato válido (V- o E- + 7-8 dígitos)
- **Nombre**: Entre 2 y 80 caracteres
- **Fecha**: Formato DD/MM/YYYY válido
- **Edad**: Número entre 3 y 25 años
- **Lugar nacimiento**: Entre 2 y 50 caracteres
- **Dirección**: Entre 10 y 150 caracteres
- **Sexo**: M o F obligatorio

### Seguridad
- Escapado de todos los datos de entrada
- Sanitización para prevenir XSS
- Validación de tipos de datos
- Logging de intentos maliciosos

## Compatibilidad

### Versiones PHP Soportadas
- ✅ PHP 4.4.x
- ✅ PHP 5.0.x - 5.6.x
- ⚠️ PHP 7.x (requiere modificaciones para extensión MySQL)
- ⚠️ PHP 8.x (requiere migración a MySQLi/PDO)

### Funciones Deprecadas Utilizadas
El sistema usa intencionalmente funciones de PHP 4.x/5.x para mantener compatibilidad:
- `mysql_*` functions (deprecadas desde PHP 5.5.0)
- `ereg` functions (reemplazadas por `preg_match`)

## Archivos de Log

El sistema genera logs automáticamente en `/logs/`:
- `database_errors.log`: Errores de base de datos
- `sistema_YYYY-MM-DD.log`: Errores generales del sistema

## Migraciones Futuras

Para versiones modernas de PHP (7+), considere:

1. **Reemplazar MySQL extension**:
   ```php
   mysql_connect() → mysqli_connect() o PDO
   mysql_query() → mysqli_query() o PDO::query()
   ```

2. **Actualizar validaciones**:
   ```php
   ereg() → preg_match()
   ```

3. **Mejorar seguridad**:
   - Usar prepared statements
   - Implementar CSRF tokens
   - Agregar autenticación JWT

## Ejemplos de Uso

### Uso Básico
```php
// Crear instancia del controlador
$alumnoController = new AlumnoController();

// Consultar alumno
$datos = $alumnoController->consultarAlumno('V-', '12345678');

// Actualizar datos
$nuevos_datos = array(
    'ci_alu' => '12345678',
    'nac_alu' => 'V-',
    'nom_alu' => 'Juan Pérez',
    // ... otros campos
);
$exito = $alumnoController->actualizarAlumno($nuevos_datos);
```

### Uso de Utilidades
```php
$utils = obtener_utils();

// Convertir fecha
$fecha_normal = $utils->convertirFechaMysqlANormal('2023-03-15');
// Resultado: "15/03/2023"

// Calcular edad
$edad = $utils->calcularEdad('2010-03-15');

// Validar cédula
$esValida = $utils->validarCedula('V-', '12345678');
```

## Soporte y Mantenimiento

Este es un sistema de demostración para repositorio. Para uso en producción, considere:

1. Migración a PHP moderno (7.4+)
2. Uso de framework moderno (Laravel, Symfony, etc.)
3. Implementación de tests unitarios
4. Configuración de CI/CD

## Licencia

Sistema educativo para fines de demostración y aprendizaje.

---

**Versión**: 2.0  
**Compatibilidad**: PHP 4.x/5.x  
**Fecha**: Octubre 2025  
**Estado**: Mejorado para repositorio