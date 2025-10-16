<?php
/**
 * Sistema de Actualización de Alumnos - Versión Mejorada
 * Compatible con PHP 4.x/5.x con mejoras de seguridad y POO
 * 
 * @author Sistema Escuela Guaricha - Mejorado
 * @version 2.0
 */

// Iniciar sesión y configuración
session_start();
error_reporting(E_ERROR | E_WARNING | E_PARSE); // Para compatibilidad con PHP 4.x/5.x

// Incluir clases necesarias
require_once(dirname(__FILE__) . '/classes/AlumnoController.php');

// Inicializar controlador
$alumnoController = new AlumnoController();
$utils = obtener_utils();

// Inicializar variables
$datos_alumno = array(
    'ci_alu' => '',
    'nac_alu' => '',
    'nom_alu' => '',
    'fecha_nac' => '',
    'edad' => '',
    'lugar_nac' => '',
    'dir_alu' => '',
    'sexo' => '',
    'id_alu' => '',
    'borrado' => '0'
);

$alertas_js = '';
$accion_realizada = false;

// Procesar datos del formulario si se envió
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener datos del POST y sanitizarlos básicamente
    $datos_post = array();
    $campos = array('ci_alu', 'nac_alu', 'nom_alu', 'fecha_nac', 'edad', 
                   'lugar_nac', 'dir_alu', 'sexo', 'id_alu', 'button', 'borrado');
    
    foreach ($campos as $campo) {
        $datos_post[$campo] = isset($_POST[$campo]) ? trim($_POST[$campo]) : '';
    }
    
    $accion = $datos_post['button'];
    
    // Procesar según la acción solicitada
    switch ($accion) {
        case 'Consultar':
            if (!empty($datos_post['ci_alu'])) {
                $resultado = $alumnoController->consultarAlumno($datos_post['nac_alu'], $datos_post['ci_alu']);
                
                if ($resultado !== false) {
                    // Llenar datos para mostrar en el formulario
                    $datos_alumno['ci_alu'] = $resultado['ci_alu'];
                    $datos_alumno['nac_alu'] = $resultado['nac_alu'];
                    $datos_alumno['nom_alu'] = $resultado['nom_alu'];
                    $datos_alumno['fecha_nac'] = $resultado['fecha_nac_display'];
                    $datos_alumno['edad'] = $resultado['edad_calculada'];
                    $datos_alumno['lugar_nac'] = $resultado['lugar_nac'];
                    $datos_alumno['dir_alu'] = $resultado['dir_alu'];
                    $datos_alumno['sexo'] = $resultado['sexo'];
                    $datos_alumno['id_alu'] = $resultado['id_alu'];
                    $datos_alumno['borrado'] = $resultado['borrado'];
                } else {
                    // Mantener la cédula consultada para referencia
                    $datos_alumno['ci_alu'] = $datos_post['ci_alu'];
                    $datos_alumno['nac_alu'] = $datos_post['nac_alu'];
                }
            } else {
                $alumnoController->limpiarMensajes();
                $errores_temp = array('Debe escribir la Cédula del alumno, este campo no puede estar vacío.');
                $alertas_js .= $utils->generarAlerta($errores_temp[0]);
            }
            
            $accion_realizada = true;
            break;
            
        case 'Actualizar':
            if (!empty($datos_post['id_alu'])) {
                $exito = $alumnoController->actualizarAlumno($datos_post);
                
                if ($exito) {
                    // Recargar datos actualizados
                    $resultado = $alumnoController->consultarAlumno($datos_post['nac_alu'], $datos_post['ci_alu']);
                    if ($resultado !== false) {
                        $datos_alumno['ci_alu'] = $resultado['ci_alu'];
                        $datos_alumno['nac_alu'] = $resultado['nac_alu'];
                        $datos_alumno['nom_alu'] = $resultado['nom_alu'];
                        $datos_alumno['fecha_nac'] = $resultado['fecha_nac_display'];
                        $datos_alumno['edad'] = $resultado['edad_calculada'];
                        $datos_alumno['lugar_nac'] = $resultado['lugar_nac'];
                        $datos_alumno['dir_alu'] = $resultado['dir_alu'];
                        $datos_alumno['sexo'] = $resultado['sexo'];
                        $datos_alumno['id_alu'] = $resultado['id_alu'];
                    }
                } else {
                    // Mantener datos del formulario para corrección
                    foreach ($datos_post as $campo => $valor) {
                        if (isset($datos_alumno[$campo])) {
                            $datos_alumno[$campo] = $valor;
                        }
                    }
                }
            } else {
                $alumnoController->limpiarMensajes();
                $errores_temp = array('Debe consultar un alumno antes de actualizar.');
                $alertas_js .= $utils->generarAlerta($errores_temp[0]);
            }
            
            $accion_realizada = true;
            break;
            
        case 'Eliminar':
            if (!empty($datos_post['id_alu'])) {
                $exito = $alumnoController->eliminarAlumno($datos_post['id_alu']);
                
                if ($exito) {
                    // Limpiar formulario después de eliminar
                    $datos_alumno = array(
                        'ci_alu' => '',
                        'nac_alu' => '',
                        'nom_alu' => '',
                        'fecha_nac' => '',
                        'edad' => '',
                        'lugar_nac' => '',
                        'dir_alu' => '',
                        'sexo' => '',
                        'id_alu' => '',
                        'borrado' => '0'
                    );
                }
            } else {
                $alumnoController->limpiarMensajes();
                $errores_temp = array('Debe consultar un alumno antes de eliminar.');
                $alertas_js .= $utils->generarAlerta($errores_temp[0]);
            }
            
            $accion_realizada = true;
            break;
            
        case 'Limpiar':
            // Ya están inicializados los datos en vacío
            $accion_realizada = true;
            break;
    }
    
    // Generar alertas si se realizó una acción
    if ($accion_realizada) {
        $alertas_js .= $alumnoController->generarAlertas();
    }
}

// Función auxiliar para generar options seleccionados
function generar_option_selected($valor_actual, $valor_opcion) {
    return ($valor_actual == $valor_opcion) ? 'selected="selected"' : '';
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<title>ACTUALIZAR DATOS DE ALUMNOS</title>
<style type="text/css">
body {
    font-family: Verdana, Geneva, sans-serif;
    font-size: 12px;
    margin: 0;
    padding: 0;
    background-color: #f5f5f5;
}

.contenedor-principal {
    max-width: 1024px;
    margin: 0 auto;
    padding: 20px;
}

.caja {
    -webkit-box-shadow: 5px 5px 5px rgba(0,0,0,.3);
    -moz-box-shadow: 5px 5px 4px rgba(0,0,0,.3);
    box-shadow: 5px 5px 5px rgba(0,0,0,.3);
    padding: 15px;
    background: #ffffff;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.titulo-principal {
    text-shadow: 0.05em 0.05em 0.03em #000;
    color: #000;
    font-family: Arial Black, Gadget, sans-serif;
    font-size: 24px;
    text-align: center;
    margin: 0;
    padding: 10px;
}

.formulario-tabla {
    width: 100%;
    border-collapse: collapse;
    margin: 10px 0;
}

.formulario-tabla td {
    padding: 8px;
    vertical-align: middle;
}

.campo-label {
    background-color: #f9f9f9;
    font-weight: bold;
    width: 120px;
    text-align: right;
    padding-right: 10px;
}

.campo-input {
    background-color: #ffffff;
}

.campo-alternado {
    background-color: #f0f0f0;
}

.input-texto {
    padding: 4px;
    border: 1px solid #ccc;
    border-radius: 3px;
    font-family: Verdana, Geneva, sans-serif;
    font-size: 12px;
}

.input-texto:focus {
    border-color: #66afe9;
    outline: none;
    box-shadow: 0 0 5px rgba(102, 175, 233, 0.6);
}

.select-campo {
    padding: 4px;
    border: 1px solid #ccc;
    border-radius: 3px;
    background-color: white;
    font-family: Verdana, Geneva, sans-serif;
    font-size: 12px;
}

.boton {
    background: linear-gradient(to bottom, #4CAF50, #45a049);
    border: none;
    color: white;
    padding: 8px 16px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 12px;
    margin: 2px;
    cursor: pointer;
    border-radius: 4px;
    transition: background-color 0.3s;
}

.boton:hover {
    background: linear-gradient(to bottom, #45a049, #4CAF50);
}

.boton-consultar {
    background: linear-gradient(to bottom, #2196F3, #1976D2);
}

.boton-consultar:hover {
    background: linear-gradient(to bottom, #1976D2, #2196F3);
}

.boton-eliminar {
    background: linear-gradient(to bottom, #f44336, #d32f2f);
}

.boton-eliminar:hover {
    background: linear-gradient(to bottom, #d32f2f, #f44336);
}

.boton-limpiar {
    background: linear-gradient(to bottom, #ff9800, #f57c00);
}

.boton-limpiar:hover {
    background: linear-gradient(to bottom, #f57c00, #ff9800);
}

.seccion-titulo {
    background-color: #e9e9e9;
    font-weight: bold;
    text-align: center;
    padding: 10px;
    color: #333;
}

.botones-container {
    text-align: center;
    padding: 15px;
    background-color: #f8f8f8;
}

.nota-informativa {
    text-align: center;
    font-style: italic;
    color: #666;
    padding: 10px;
    background-color: #fffbf0;
    border: 1px solid #ffd700;
    border-radius: 4px;
    margin-top: 10px;
}

.info-fecha {
    font-size: 11px;
    color: #888;
    font-style: italic;
}

a {
    text-decoration: none;
    color: #333;
}

a:hover {
    color: #666;
}
</style>

<script type="text/javascript">
// Función para validar solo números
function ValNumero(control) {
    var valor = control.value;
    var numeroLimpio = '';
    
    for (var i = 0; i < valor.length; i++) {
        if (valor.charAt(i) >= '0' && valor.charAt(i) <= '9') {
            numeroLimpio += valor.charAt(i);
        }
    }
    
    control.value = numeroLimpio;
}

// Función para validar formulario antes del envío
function validarFormulario(accion) {
    if (accion === 'Consultar') {
        var cedula = document.getElementById('ci_alu').value;
        if (cedula.trim() === '') {
            alert('Debe ingresar el número de cédula para consultar.');
            return false;
        }
    }
    
    if (accion === 'Actualizar' || accion === 'Eliminar') {
        var idAlumno = document.getElementById('id_alu').value;
        if (idAlumno.trim() === '') {
            alert('Debe consultar un alumno antes de ' + accion.toLowerCase() + '.');
            return false;
        }
    }
    
    return true;
}

// Función para confirmar eliminación
function confirmarEliminacion() {
    return confirm('¿Está seguro de que desea eliminar este alumno? Esta acción se puede revertir desde la papelera de reciclaje.');
}
</script>
</head>

<body>
<div class="contenedor-principal">
    <!-- Mostrar alertas JavaScript si las hay -->
    <?php if (!empty($alertas_js)) echo $alertas_js; ?>
    
    <form id="form1" name="form1" method="post" action="act_alumno_mejorado.php">
        
        <!-- Título principal -->
        <div class="caja">
            <h1 class="titulo-principal">ACTUALIZAR DATOS DE ALUMNOS</h1>
        </div>
        
        <!-- Formulario principal -->
        <div class="caja">
            <table class="formulario-tabla">
                <tr>
                    <td colspan="3" class="seccion-titulo">DATOS DEL ALUMNO</td>
                </tr>
                
                <tr>
                    <td class="campo-label">Cédula:</td>
                    <td colspan="2" class="campo-input">
                        <select name="nac_alu" id="nac_alu" class="select-campo">
                            <option value=""></option>
                            <option value="V-" <?php echo generar_option_selected($datos_alumno['nac_alu'], 'V-'); ?>>V-</option>
                            <option value="E-" <?php echo generar_option_selected($datos_alumno['nac_alu'], 'E-'); ?>>E-</option>
                        </select>
                        <input name="ci_alu" type="text" id="ci_alu" class="input-texto" 
                               value="<?php echo htmlspecialchars($datos_alumno['ci_alu']); ?>" 
                               onkeyup="ValNumero(this);" maxlength="8" size="15" />
                        <input type="submit" name="button" value="Consultar" class="boton boton-consultar"
                               onclick="return validarFormulario('Consultar');" />
                        
                        <!-- Campos ocultos -->
                        <input name="id_alu" type="hidden" id="id_alu" 
                               value="<?php echo htmlspecialchars($datos_alumno['id_alu']); ?>" />
                        <input name="borrado" type="hidden" id="borrado" 
                               value="<?php echo htmlspecialchars($datos_alumno['borrado']); ?>" />
                    </td>
                </tr>
                
                <tr class="campo-alternado">
                    <td class="campo-label">Nombre:</td>
                    <td colspan="2" class="campo-input">
                        <input name="nom_alu" type="text" id="nom_alu" class="input-texto"
                               value="<?php echo htmlspecialchars($datos_alumno['nom_alu']); ?>" 
                               size="60" maxlength="80" />
                    </td>
                </tr>
                
                <tr>
                    <td class="campo-label">Fecha de Nacimiento:</td>
                    <td class="campo-input">
                        <input name="fecha_nac" type="text" id="fecha_nac" class="input-texto"
                               value="<?php echo htmlspecialchars($datos_alumno['fecha_nac']); ?>" 
                               maxlength="10" size="12" placeholder="DD/MM/YYYY" />
                    </td>
                    <td class="info-fecha">
                        Formato: DD/MM/YYYY (Ej: 15/03/2010)
                    </td>
                </tr>
                
                <tr class="campo-alternado">
                    <td class="campo-label">Edad:</td>
                    <td colspan="2" class="campo-input">
                        <input name="edad" type="text" id="edad" class="input-texto"
                               value="<?php echo htmlspecialchars($datos_alumno['edad']); ?>" 
                               onkeyup="ValNumero(this);" maxlength="2" size="5" />
                        años
                    </td>
                </tr>
                
                <tr>
                    <td class="campo-label">Lugar de Nacimiento:</td>
                    <td colspan="2" class="campo-input">
                        <input name="lugar_nac" type="text" id="lugar_nac" class="input-texto"
                               value="<?php echo htmlspecialchars($datos_alumno['lugar_nac']); ?>" 
                               maxlength="50" size="50" />
                    </td>
                </tr>
                
                <tr class="campo-alternado">
                    <td class="campo-label">Dirección:</td>
                    <td colspan="2" class="campo-input">
                        <input name="dir_alu" type="text" id="dir_alu" class="input-texto"
                               value="<?php echo htmlspecialchars($datos_alumno['dir_alu']); ?>" 
                               maxlength="150" size="80" />
                    </td>
                </tr>
                
                <tr>
                    <td class="campo-label">Sexo:</td>
                    <td colspan="2" class="campo-input">
                        <select name="sexo" id="sexo" class="select-campo">
                            <option value="">Seleccione...</option>
                            <option value="M" <?php echo generar_option_selected($datos_alumno['sexo'], 'M'); ?>>Masculino</option>
                            <option value="F" <?php echo generar_option_selected($datos_alumno['sexo'], 'F'); ?>>Femenino</option>
                        </select>
                    </td>
                </tr>
            </table>
            
            <!-- Botones de acción -->
            <div class="botones-container">
                <input type="submit" name="button" value="Actualizar" class="boton"
                       onclick="return validarFormulario('Actualizar');" />
                <input type="submit" name="button" value="Eliminar" class="boton boton-eliminar"
                       onclick="return validarFormulario('Eliminar') && confirmarEliminacion();" />
                <input type="submit" name="button" value="Limpiar" class="boton boton-limpiar" />
            </div>
            
            <!-- Nota informativa -->
            <div class="nota-informativa">
                <strong>Nota:</strong> Verifique los datos antes de pulsar uno de los botones. 
                Los cambios se guardarán inmediatamente en la base de datos.
            </div>
        </div>
    </form>
</div>

</body>
</html>