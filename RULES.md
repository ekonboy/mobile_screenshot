Quiero que me ayudes a diseñar y desarrollar una aplicación web **mobile-first** hecha en **PHP nativo + MySQL + Bootstrap 5**, pensada para **subir capturas de pantalla e imágenes desde el móvil** y **gestionarlas cómodamente desde escritorio**.

## Objetivo general

La aplicación será una web accesible desde navegador.
En **móvil**, su función principal será **subir imágenes rápidamente** (sobre todo screenshots), en lotes grandes.
En **escritorio**, será un panel de gestión visual para **ver, filtrar, categorizar y organizar** esas imágenes.

## Requisitos funcionales

### Parte móvil

* La interfaz móvil debe estar pensada solo para **subir imágenes**, no para gestionar la galería.
* Debe permitir seleccionar y subir **muchas imágenes a la vez** (mínimo 30, idealmente más).
* El flujo móvil debe ser muy rápido:

  1. abrir app
  2. pulsar botón grande de subida
  3. elegir imágenes
  4. preview opcional
  5. subir
* No quiero vista de biblioteca ni gestión avanzada en móvil.
* La galería del teléfono ya sirve para ver imágenes; la app móvil solo debe enfocarse en la subida.

### Procesamiento de imágenes

* Las imágenes subidas deben convertirse automáticamente a **WebP** para reducir peso.
* El sistema debe:

  * aceptar JPG, PNG y WebP
  * validar que sean imágenes reales
  * renombrarlas automáticamente
  * generar miniaturas para escritorio
* El nombre final del archivo debe seguir este formato:
  **dia_mes_año_nombre-aleatorio.webp**
* Reglas del nombre:

  * sin espacios
  * en minúsculas
  * sin caracteres especiales raros
  * usar guiones en lugar de espacios
* Ejemplo:
  `28_02_2026_error-checkout-a8f3k2.webp`

### Parte escritorio

* Debe haber una interfaz de gestión a **ancho completo del monitor** (`container-fluid`), no una vista estrecha.
* La vista escritorio sí debe permitir:

  * ver todas las imágenes en grid
  * seleccionar muchas imágenes (por ejemplo 30)
  * asignarles una categoría en lote
  * moverlas a otra categoría en lote
  * crear categorías
  * ordenar categorías
  * filtrar por categoría
  * ver cantidad de imágenes
  * ver peso total por categoría
* No quiero tablas clásicas: prefiero **cards / miniaturas** en un grid visual.
* Debe haber acciones masivas:

  * seleccionar todas
  * cambiar categoría
  * borrar
  * recategorizar

### Categorías

* **No quiero organizar por carpetas de categorías en el servidor**.
* Las categorías deben existir en **base de datos**, no en el sistema de archivos.
* Quiero poder:

  * crear categorías
  * renombrarlas
  * reordenarlas
  * asignar una categoría a muchas imágenes de golpe
* También quiero una categoría implícita o filtro para **“sin categoría”**.

### Almacenamiento

* No quiero una estructura de carpetas compleja por categorías o clientes.
* Solo acepto, si hace falta, una estructura técnica mínima por fecha, por ejemplo:

  * `/storage/uploads/año/mes/`
  * `/storage/thumbs/año/mes/`
* La lógica real de organización debe vivir en la base de datos.

### Estadísticas

* Quiero que el sistema pueda mostrar:

  * número total de imágenes
  * peso total acumulado
  * número de imágenes por categoría
  * peso total por categoría

### Filtros

Quiero filtros pensados para escritorio, basados en base de datos, no en carpetas:

* por categoría
* sin categoría
* por fecha
* por lote de subida
* por texto / nombre
* por recientes

## Requisitos técnicos

* Stack:

  * PHP nativo
  * MySQL
  * Bootstrap 5
  * JavaScript vanilla si hace falta
* Arquitectura limpia, modular y sencilla.
* No quiero frameworks pesados para esta primera versión.
* El código debe ser mantenible, claro y bien estructurado.

## Lo que necesito de ti

Quiero que empieces proponiendo:

1. **Arquitectura del proyecto**

   * estructura de carpetas
   * flujo móvil
   * flujo escritorio

2. **Diseño de base de datos**

   * tablas necesarias
   * relaciones
   * campos recomendados

3. **Flujo de subida**

   * subida múltiple
   * validación
   * conversión a WebP
   * generación de miniaturas
   * renombrado automático

4. **Diseño de la interfaz**

   * pantalla móvil de subida
   * panel escritorio de gestión
   * filtros
   * acciones en lote

5. **Fases de desarrollo**

   * MVP
   * mejoras posteriores

## Importante

* Piensa como si esta app fuera una herramienta real de trabajo diario.
* Prioriza velocidad, claridad y facilidad de uso.
* No propongas funciones innecesarias al inicio.
* Primero necesito una base sólida, práctica y escalable.

Empieza por darme una **propuesta técnica completa del MVP**, bien organizada y orientada a implementación real.
