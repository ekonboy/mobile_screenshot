# Mobile Screenshot

Aplicacion web mobile-first para subir, convertir y organizar capturas de pantalla e imagenes desde movil y escritorio.

## Stack

- PHP 8+
- MySQL o MariaDB
- Arquitectura MVC simple
- Bootstrap 5
- JavaScript vanilla
- GD para conversion a WebP y generacion de thumbnails

## Funcionalidades

- Subida multiple de imagenes desde movil
- Conversion automatica a WebP
- Generacion de thumbnails
- Galeria de escritorio con filtros
- Busqueda de imagenes
- Categorias
- Acciones masivas para asignar categoria o borrar

## Estructura

```text
assets/                Recursos estaticos
config/                Configuracion de app y base de datos
database/              SQL y migraciones
public/                Entrypoints y endpoints API
src/controllers/       Controladores
src/core/              Servicios base
src/models/            Acceso a datos
src/views/             Vistas mobile y desktop
storage/uploads/       Imagenes generadas
storage/thumbs/        Thumbnails generados
```

## Requisitos

- PHP 8.0 o superior
- Extensiones PHP: `pdo_mysql`, `gd`
- Apache o Nginx
- MySQL 8+ o MariaDB 10.3+

## Instalacion local con XAMPP

1. Coloca el proyecto en `htdocs/Mobile_screenshot`.
2. Crea la base de datos:

```sql
CREATE DATABASE mobilescreenshot CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Importa una migracion, por ejemplo:

```bash
mysql -u root -p mobilescreenshot < database/migrations/001_create_tables.sql
```

4. Revisa la configuracion en `config/database.php`.
5. Revisa `config/app.php` y confirma que `BASE_URL` coincide con tu ruta local:

```php
const BASE_URL = '/mobile_screenshot';
```

6. Asegura que existen estas carpetas:

```text
storage/
storage/uploads/
storage/thumbs/
```

7. Abre la aplicacion en:

```text
http://localhost/mobile_screenshot/
```

## Configuracion importante

### Base URL

La app usa rutas hardcodeadas con `/mobile_screenshot` en varios archivos. Si cambias el nombre de la carpeta o publicas en otro subdirectorio, debes ajustar al menos:

- `config/app.php`
- enlaces y redirecciones en `public/` y `src/controllers/`

### Base de datos

Actualmente la conexion se resuelve desde:

- `config/database.php`
- `config/database.server.php`

No es buena idea guardar credenciales reales en Git. Lo recomendable es moverlas a variables de entorno o a un archivo local ignorado por `.gitignore`.

### Subidas y almacenamiento

- Las imagenes finales se guardan en `storage/uploads/YYYY/MM`
- Los thumbnails se guardan en `storage/thumbs/YYYY/MM`
- El `.gitignore` ignora esos archivos generados pero conserva los `.htaccess`

### Limites de imagen

Puedes ajustar estos valores en `config/app.php`:

```php
const UPLOAD_MAX_SIZE = 10485760;
const THUMBNAIL_WIDTH = 300;
const THUMBNAIL_HEIGHT = 300;
const MAX_IMAGE_WIDTH = 1920;
const WEBP_QUALITY = 80;
```

## Rutas principales

- `/` o `/mobile_screenshot/`:
  pantalla de subida en movil
- `/public/gallery.php`:
  galeria de escritorio

## API

### Upload

- `POST /public/api/upload.php`

Campo esperado:

- `images[]`

### Gallery

- `GET /public/api/gallery.php?action=stats`
- `POST /public/api/gallery.php?action=update_category`
- `POST /public/api/gallery.php?action=delete`

### Categories

- `POST /public/api/categories.php?action=create`
- `POST /public/api/categories.php?action=update`
- `POST /public/api/categories.php?action=delete`
- `POST /public/api/categories.php?action=reorder`
- `GET /public/api/categories.php?action=get_all`

## Flujo de uso

### Movil

1. Entra en la raiz del proyecto desde el telefono.
2. Selecciona una o varias imagenes.
3. La app valida formato y tamano.
4. Convierte a WebP y genera thumbnail.
5. Guarda metadatos en la base de datos.

### Escritorio

1. Abre `public/gallery.php`.
2. Filtra por categoria, recientes o busqueda.
3. Selecciona imagenes para acciones masivas.
4. Asigna categoria o elimina.

## Seguridad y observaciones

- Solo se aceptan `jpg`, `png` y `webp`
- El borrado usa una password hardcodeada en `src/controllers/GalleryController.php`
- Hay scripts de prueba y diagnostico en `public/` que conviene revisar antes de publicar en produccion

## Git

El `.gitignore` esta preparado para este proyecto:

- ignora `storage/uploads` y `storage/thumbs`
- ignora archivos temporales y de editor
- mantiene los `.htaccess` de `storage`
- deja preparado el repo por si en el futuro agregas `vendor` o `node_modules`

## Siguiente mejora recomendada

1. Mover credenciales y secretos a `.env`
2. Sacar la password de borrado del codigo
3. Eliminar o proteger scripts de diagnostico en `public/`
