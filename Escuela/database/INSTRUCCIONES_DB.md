# 📊 Instalación de Base de Datos - Sistema Escuela Guaricha

## 🎯 Archivos SQL Disponibles

He creado **dos versiones** de la base de datos para que elijas la que prefieras:

### 1. **`escuela_database.sql`** - Versión Completa ⭐ 
- **Estructura completa** con todas las tablas del sistema
- **Datos de ejemplo** para probar inmediatamente  
- **Vistas y procedimientos** almacenados
- **Optimizaciones** e índices
- **Sistema de auditoría** incluido

### 2. **`escuela_basica.sql`** - Versión Mínima 🚀
- **Solo tablas esenciales** para el funcionamiento básico
- **Datos mínimos** de prueba
- **Más liviana** y rápida de instalar
- **Ideal para desarrollo** rápido

## 🛠️ Instrucciones de Instalación

### Opción 1: Usando phpMyAdmin (Recomendado)

1. **Abrir phpMyAdmin** en tu navegador:
   ```
   http://localhost/phpmyadmin/
   ```

2. **Ejecutar el script**:
   - Ir a la pestaña **"SQL"**
   - **Copiar y pegar** todo el contenido de uno de los archivos SQL
   - Hacer clic en **"Continuar"**

2. **Verificar instalación**:
   - Refrescar la lista de bases de datos
   - Verificar que existe la base `escuela_guaricha`
   - Revisar que las tablas se crearon correctamente

### Opción 2: Usando MySQL Command Line

1. **Abrir terminal/cmd** y conectar a MySQL:
   ```bash
   mysql -u root -p1234
   ```

2. **Ejecutar el archivo SQL**:
   ```sql
   source C:/xampp/htdocs/Escuela_Guaricha/Escuela/database/escuela_database.sql
   ```

3. **Verificar**:
   ```sql
   SHOW DATABASES;
   USE escuela_guaricha;
   SHOW TABLES;
   ```

### Opción 3: Desde XAMPP Control Panel

1. **Iniciar MySQL** desde XAMPP
2. **Abrir Shell** desde XAMPP
3. **Ejecutar**:
   ```bash
   mysql -u root -p1234 < "C:/xampp/htdocs/Escuela_Guaricha/Escuela/database/escuela_database.sql"
   ```

## 🔑 Credenciales por Defecto

Una vez instalada la base de datos, tendrás estos usuarios de prueba:

### Usuario del Sistema Web:
- **Usuario**: `admin`
- **Contraseña**: `admin123`
- **Nivel**: Administrador (puede acceder a todo)

### Usuario Profesor (si usas la versión completa):
- **Usuario**: `profesor1`  
- **Contraseña**: `prof123`
- **Nivel**: Profesor (acceso limitado)

### Base de Datos MySQL:
- **Host**: `localhost`
- **Usuario**: `root`
- **Contraseña**: `1234`
- **Base de datos**: `escuela_guaricha`

## 📋 Tablas Creadas

### Tablas Principales:
- **`usuarios`** - Usuarios del sistema (admin, profesores)
- **`rep`** - Representantes de estudiantes
- **`alumno`** - Estudiantes (tabla principal del sistema)
- **`profesor`** - Profesores
- **`curso`** - Cursos/Grados disponibles

### Tablas Adicionales (solo versión completa):
- **`inscripcion`** - Inscripciones de alumnos en cursos
- **`promocion`** - Promociones de estudiantes  
- **`retiro_alumno`** - Registro de retiros
- **`auditoria`** - Log de acciones del sistema

## 🧪 Datos de Prueba Incluidos

### Representantes de Ejemplo:
- **José Rodríguez** (V-11111111)
- **María Silva** (V-22222222)  
- **Carlos Méndez** (V-33333333)

### Alumnos de Ejemplo:
- **Juan Carlos Rodríguez** (V-30111111) - 14 años
- **Sofía Méndez Torres** (V-30222222) - 13 años
- **Miguel Ángel López** (V-30333333) - 15 años

### Profesores de Ejemplo:
- **Luis Alberto Martínez** - Matemáticas
- **Ana María Fernández** - Lengua y Literatura
- **Pedro José Gutiérrez** - Ciencias Naturales

## ✅ Verificación de Instalación

Para verificar que todo funciona correctamente:

1. **Probar conexión PHP**:
   ```
   http://localhost/Escuela_Guaricha/Escuela/act_alumno_mejorado.php
   ```

2. **Consultar alumno de prueba**:
   - Nacionalidad: `V-`
   - Cédula: `30111111`
   - Debería cargar: **Juan Carlos Rodríguez**

3. **Acceder al sistema**:
   ```
   http://localhost/Escuela_Guaricha/Escuela/index.php
   ```
   - Usuario: `admin`
   - Contraseña: `admin123`

## 🚨 Solución de Problemas

### Error: "Access denied for user 'root'"
```sql
-- Ejecutar en MySQL:
ALTER USER 'root'@'localhost' IDENTIFIED BY '1234';
FLUSH PRIVILEGES;
```

### Error: "Database 'escuela_guaricha' doesn't exist"
- Asegúrate de ejecutar **todo** el script SQL
- El comando `CREATE DATABASE` debe ejecutarse primero

### Error: "Table doesn't exist"  
- Verifica que todas las tablas se crearon:
```sql
USE escuela_guaricha;
SHOW TABLES;
```

### Error de caracteres especiales
- La base de datos usa `latin1` para compatibilidad con PHP 4.x/5.x
- Si ves caracteres raros, es normal en este contexto

## 📁 Ubicaciones de Archivos

```
database/
├── escuela_database.sql     # ⭐ Versión completa (recomendada)
├── escuela_basica.sql       # 🚀 Versión mínima  
└── INSTRUCCIONES_DB.md      # 📖 Este archivo
```

## 🎉 ¡Listo para Usar!

Una vez instalada la base de datos, tu sistema estará completamente funcional con:

- ✅ **Base de datos** configurada
- ✅ **Datos de prueba** cargados  
- ✅ **Usuarios** de ejemplo creados
- ✅ **Sistema PHP** listo para usar

**¡Ahora puedes probar tanto la versión original como la mejorada del sistema!** 🚀