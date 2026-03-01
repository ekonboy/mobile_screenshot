# 🚀 Mobile Screenshot - Instrucciones de Uso

## ✅ Instalación Completada

La aplicación está lista para usar. Aquí están los pasos finales:

## 📁 Añade tus recursos

### 1. Favicons (requerido)
Copia estos archivos en `assets/images/`:
- `favicon-16x16.png`
- `favicon-32x32.png` 
- `apple-icon-180x180.png`
- `favicon.ico`

### 2. Fuentes (opcional)
Si tienes fuentes personalizadas, colócalas en `assets/fonts/`

## 🌐 Acceso a la aplicación

### Desarrollo local (XAMPP)
```
http://localhost/mobile_screenshot/public/
```

### Móvil
Accede desde tu móvil al mismo URL para ver la interfaz de subida

### Escritorio
```
http://localhost/mobile_screenshot/public/gallery.php
```

## 📱 Uso Móvil

1. Abre la URL en tu móvil
2. Presiona "Seleccionar Imágenes" o arrastra archivos
3. Selecciona múltiples imágenes (mínimo 30)
4. Revisa la vista previa
5. Presiona "Subir"

## 🖥️ Uso Escritorio

1. Accede a `gallery.php`
2. Usa el sidebar para filtrar por categorías
3. Selecciona imágenes con los checkboxes
4. Usa "Acciones" para:
   - Asignar categorías en lote
   - Eliminar imágenes
   - Crear nuevas categorías

## ⌨️ Atajos de Teclado

- `Ctrl+A`: Seleccionar todas las imágenes
- `Esc`: Deseleccionar todo
- `Ctrl+F`: Buscar imágenes
- `Delete`: Eliminar seleccionadas

## 🔧 Configuración

### Base de datos
La configuración está en `config/database.php`:
- Host: localhost
- Usuario: root
- Password: (vacío)
- Database: mobilescreenshot

### Límites de subida
Edita `config/app.php`:
```php
const UPLOAD_MAX_SIZE = 10485760; // 10MB
const WEBP_QUALITY = 80;          // Calidad WebP
```

## 📂 Estructura de archivos

Las imágenes se guardan automáticamente en:
```
storage/uploads/2026/02/    # Imágenes originales
storage/thumbs/2026/02/      # Miniaturas
```

## 🚀 Despliegue a VPS

1. Sube todos los archivos al servidor
2. Configura la base de datos MySQL
3. Ajusta `config/database.php` con tus credenciales
4. Configura el dominio/subdirectorio en `config/app.php`
5. Establece permisos:
   ```bash
   chmod 755 storage/
   chmod 755 assets/
   ```

## 🔒 Seguridad

- Validación de tipos de archivo
- Límites de tamaño
- Nombres de archivo sanitizados
- Headers de seguridad configurados
- Protección contra ataques comunes

## 🐛 Troubleshooting

### Error 500
- Revisa los permisos de carpetas
- Verifica la configuración de MySQL
- Revisa el log de errores de Apache

### Imágenes no suben
- Verifica `upload_max_filesize` en `php.ini`
- Confirma que GD esté activa
- Revisa permisos de `storage/`

### Rutas incorrectas
- Ajusta `BASE_URL` en `config/app.php`
- Configura el rewrite base en `.htaccess`

## 📊 Características Implementadas

✅ **PHP nativo MVC** con PDO y consultas preparadas  
✅ **Conversión automática a WebP** con thumbnails  
✅ **Detección automática móvil/escritorio**  
✅ **Subida múltiple** con drag & drop  
✅ **Gestión por categorías** en base de datos  
✅ **Acciones masivas** (seleccionar, categorizar, borrar)  
✅ **Filtros avanzados** (categoría, búsqueda, recientes)  
✅ **Estadísticas en tiempo real**  
✅ **Responsive design** con Bootstrap 5  
✅ **URLs amigables** con .htaccess  
✅ **Seguridad** (validación, sanitización, headers)  

## 🎯 Listo para usar

La aplicación está completamente funcional y lista para:
- Desarrollo local
- Despliegue en VPS
- Uso diario de subida y gestión de imágenes

**¡Disfruta tu aplicación Mobile Screenshot!** 🎉
