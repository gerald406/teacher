# Sistema de Convocatoria Docente

Sistema web para el registro y calificación de postulantes en procesos de convocatoria docente, desarrollado con **CodeIgniter v3**, **Bootstrap 5**, **MySQL** y **SweetAlert2**.

## 🚀 Características

- ✅ Gestión completa de plazas convocadas
- ✅ Registro y administración de postulantes
- ✅ Sistema de evaluación con puntajes académicos y profesionales
- ✅ Publicación de resultados preliminares y finales con bloqueo automático
- ✅ Control de permisos por usuario y plaza
- ✅ Sistema de auditoría completo
- ✅ Interfaz moderna y responsive con Bootstrap 5
- ✅ Alertas elegantes con SweetAlert2
- ✅ Protección CSRF y seguridad robusta
- ✅ Generación de reportes

## 📋 Requisitos

- PHP 7.2 o superior
- MySQL 5.7 o superior
- Apache con mod_rewrite habilitado
- XAMPP, WAMP o similar (para desarrollo local)

## 🔧 Instalación

### 1. Clonar o descargar el proyecto

Coloca el proyecto en la carpeta `htdocs` de XAMPP:
```
C:\xampp\htdocs\teacher\
```

### 2. Crear la base de datos

1. Abre phpMyAdmin: `http://localhost/phpmyadmin`
2. Crea una nueva base de datos llamada `convocatoria_docente`
3. Importa el archivo de esquema:
   ```
   Archivo: database/schema.sql
   ```
4. (Opcional) Importa datos de prueba:
   ```
   Archivo: database/seeds.sql
   ```

### 3. Configurar la base de datos

Edita el archivo `application/config/database.php`:

```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',        // Tu usuario MySQL
    'password' => '',            // Tu contraseña MySQL
    'database' => 'convocatoria_docente',
    // ... resto de configuración
);
```

### 4. Configurar la URL base

Edita el archivo `application/config/config.php`:

```php
$config['base_url'] = 'http://localhost/teacher/';
```

### 5. Verificar permisos

Asegúrate de que las siguientes carpetas tengan permisos de escritura:
- `application/cache/`
- `application/logs/`
- `uploads/`

## 🎯 Acceso al Sistema

### URL de acceso
```
http://localhost/teacher/
```

### Credenciales de prueba (si importaste seeds.sql)

**Administrador:**
- Email: `admin@iestp.edu.pe`
- Contraseña: `admin123`

**Evaluador 1:**
- Email: `evaluador1@iestp.edu.pe`
- Contraseña: `admin123`

**Evaluador 2:**
- Email: `evaluador2@iestp.edu.pe`
- Contraseña: `admin123`

## 📚 Estructura del Proyecto

```
teacher/
├── application/
│   ├── controllers/      # Controladores (Auth, Dashboard, Plazas, etc.)
│   ├── models/          # Modelos de datos
│   ├── views/           # Vistas (layouts, auth, dashboard, etc.)
│   ├── libraries/       # Librerías personalizadas (Auth_library)
│   ├── helpers/         # Helpers (audit_helper)
│   └── config/          # Configuraciones
├── assets/
│   ├── css/            # Estilos personalizados
│   └── js/             # JavaScript personalizado
├── database/
│   ├── schema.sql      # Esquema de base de datos
│   └── seeds.sql       # Datos de prueba
└── uploads/            # Archivos subidos
```

## 🔐 Seguridad

El sistema implementa las siguientes medidas de seguridad:

- **Protección CSRF**: Tokens en todos los formularios
- **Contraseñas encriptadas**: Usando `password_hash()` con bcrypt
- **Prevención SQL Injection**: Query bindings en todas las consultas
- **Validación doble**: Cliente (JavaScript) y servidor (PHP)
- **Control de sesiones**: Sesiones almacenadas en base de datos
- **Headers de seguridad**: X-Frame-Options, X-Content-Type-Options, etc.
- **Sistema de auditoría**: Registro de todas las acciones críticas

## 📊 Flujo de Trabajo

1. **Registro de Plazas**: El administrador crea las plazas convocadas
2. **Asignación de Usuarios**: Se asignan evaluadores a cada plaza
3. **Registro de Postulantes**: Se registran los postulantes por plaza
4. **Evaluación**: Los evaluadores califican a los postulantes
5. **Publicación Preliminar**: Se publican resultados preliminares (bloqueados)
6. **Período de Reclamos**: Los postulantes pueden presentar reclamos
7. **Publicación Final**: Se publican resultados finales (bloqueados)
8. **Cuadro de Méritos**: Ranking final de postulantes

## 🛠️ Solución de Problemas

### Error: "No se puede conectar a la base de datos"
- Verifica que MySQL esté corriendo
- Revisa las credenciales en `application/config/database.php`

### Error 404 en las rutas
- Verifica que mod_rewrite esté habilitado en Apache
- Revisa que el archivo `.htaccess` esté en la raíz del proyecto

### Las sesiones no funcionan
- Verifica que la tabla `ci_sessions` exista en la base de datos
- Revisa los permisos de la carpeta `application/cache/`

## 📝 Notas Importantes

- **Cambiar la clave de encriptación**: Edita `$config['encryption_key']` en `config.php` con una clave única de 32 caracteres
- **Entorno de producción**: Cambia `ENVIRONMENT` a `production` en `index.php`
- **Backups**: Realiza respaldos periódicos de la base de datos

## 👨‍💻 Desarrollado con

- [CodeIgniter 3](https://codeigniter.com/)
- [Bootstrap 5](https://getbootstrap.com/)
- [SweetAlert2](https://sweetalert2.github.io/)
- [Bootstrap Icons](https://icons.getbootstrap.com/)

## 📄 Licencia

Este proyecto es de uso educativo y puede ser modificado según las necesidades de cada institución.

---

**Desarrollado por**: Sistema de Convocatoria Docente  
**Versión**: 1.0.0  
**Fecha**: Febrero 2026
