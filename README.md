# Sistema de Trámites Universitarios

## Autores
- Stephanie Lorena Lopez
- Celeste Portugal Usnayo

## Descripción del Proyecto
Este proyecto es un sistema web para la gestión de trámites universitarios. Permite a los usuarios registrarse, iniciar sesión, crear y listar trámites, y a los administradores generar reportes y recibir notificaciones relacionadas con los trámites. El objetivo es digitalizar y facilitar el seguimiento de solicitudes y trámites dentro de una institución educativa.

## Tecnologías Utilizadas
- PHP (puro, sin framework)
- MySQL / MariaDB
- Apache (XAMPP)
- HTML, CSS, JavaScript
- CSS/JS propios en `public/css` y `public/js`

## Requisitos para Ejecutar el Proyecto
- Sistema operativo: Windows (se puede ejecutar también en Linux/Mac con pasos equivalentes)
- XAMPP (Apache + MySQL) o stack similar instalado
- PHP 7.4 o superior (recomendado PHP 8.x)
- Navegador web moderno (Chrome, Firefox, Edge)

## Pasos para Ejecutar el Proyecto (Windows / XAMPP)

### Configuración Inicial
1. Instalar XAMPP: descargar desde https://www.apachefriends.org/ e instalar.
2. Copiar el proyecto a la carpeta `C:\xampp\htdocs\` dejando la carpeta `sistema-tramites-universitarios` completa.
3. Abrir el Panel de Control de XAMPP y arrancar `Apache` y `MySQL`.

### Configuración de Base de Datos
4. Crear la base de datos:
   - Abrir `http://localhost/phpmyadmin/` en el navegador.
   - Crear una nueva base de datos, por ejemplo `tramites_db`.
   - Importar las tablas usando los archivos SQL en `database/migrations/` (por ejemplo `001_create_users_table.sql`, `002_create_tramites_table.sql`).

### Configuración de la Aplicación
5. Configurar la conexión a la base de datos:
   - Abrir el archivo `app/config/database.php` o `app/config/config.php` y ajustar las constantes/valores `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` para que coincidan con la base de datos creada.

### Ejecución
6. Abrir el proyecto en el navegador:
   - Acceder a `http://localhost/sistema-tramites-universitarios/public/` (o `http://localhost/sistema-tramites-universitarios/` dependiendo de tu configuración de Apache).

## Principales Funcionalidades

### 1. Registro e Inicio de Sesión
**Descripción:** Los usuarios pueden crear una cuenta y acceder al sistema para gestionar trámites.

**Ruta:** `/public/index.php` (ver `controllers/AuthController.php`)

![Login y Registro](docs/screenshots/login_register.png)

### 2. Crear Trámite
**Descripción:** Un usuario autenticado puede completar un formulario para crear un nuevo trámite (tipo, descripción, archivos adjuntos, etc.).

**Ruta:** `public/tramites/create.php` (ver `controllers/TramiteController.php`)

![Crear Trámite](docs/screenshots/crear_tramite.png)

### 3. Listar Trámites
**Descripción:** Mostrar la lista de trámites registrados, con filtros por estado/fecha/usuario.

**Ruta:** `public/tramites/list.php`

![Listar Trámites](docs/screenshots/listar_tramites.png)

### 4. Generar Reportes
**Descripción:** Generar reportes básicos de trámites (por periodo, por tipo, por estado).

**Archivos:** `controllers/ReporteController.php` y vistas en `views/reportes/`

![Generar Reportes](docs/screenshots/reportes.png)

### 5. Sistema de Notificaciones
**Descripción:** Sistema básico de notificaciones para alertar cambios relevantes en trámites.

**Archivo:** `models/Notificacion.php`

![Notificaciones](docs/screenshots/notificaciones.png)

## Estructura del Proyecto`

**Subir a GitHub / Distribución:**
- Para publicar en GitHub: inicializar un repositorio en la carpeta del proyecto, agregar `.gitignore` apropiado, hacer commit y subir a un repositorio remoto.
- Comando ejemplo (PowerShell):

```
cd C:\xampp\htdocs\sistema-tramites-universitarios
git init
git add .
git commit -m "Proyecto final - Sistema de Trámites Universitarios"
git remote add origin https://github.com/tu_usuario/tu_repo.git
git push -u origin main
```
