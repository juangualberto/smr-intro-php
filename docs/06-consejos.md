### 6. Consejos y recomendaciones

Para abordar esta práctica con éxito, es importante seguir una serie de recomendaciones que evitarán errores frecuentes y facilitarán el desarrollo progresivo del proyecto.

#### Trabaja por fases, no intentes hacerlo todo a la vez

Uno de los errores más habituales es intentar adaptar todo el proyecto de golpe.

Se recomienda seguir este orden:

1. Comprobar que XAMPP funciona correctamente
2. Crear una página PHP sencilla y probarla en el navegador
3. Implementar `header.php` y `footer.php`
4. Convertir una sola página (por ejemplo, `index.php`)
5. Adaptar el menú
6. Añadir el resto de páginas
7. Implementar la base de datos
8. Añadir el guardado de puntuaciones

Si una fase no funciona, no avances a la siguiente.


#### Comprende qué hace PHP y qué hace JavaScript

Es fundamental no confundir responsabilidades:

* **PHP (servidor):**

  * Genera HTML
  * Procesa formularios
  * Accede a la base de datos

* **JavaScript (cliente):**

  * Gestiona el tablero del juego
  * Maneja eventos (clics, interacción)
  * Actualiza la interfaz en tiempo real

No intentes hacer en PHP lo que ya funciona correctamente en JavaScript.


#### Cuidado con los includes

Al trabajar con `header.php` y `footer.php`, debes prestar especial atención a:

* Abrir y cerrar correctamente etiquetas HTML (`<html>`, `<body>`, etc.)
* No duplicar etiquetas
* Mantener una estructura coherente

Un error típico es dejar etiquetas sin cerrar o repetir partes del documento.


#### Revisa siempre la salida en el navegador

Cada cambio que hagas:

* Guarda los archivos
* Recarga la página en el navegador
* Observa posibles errores

Si algo falla:

* Revisa el código PHP
* Comprueba la consola del navegador (F12)
* Verifica si Apache está funcionando


#### Activa la visualización de errores en PHP

Durante el desarrollo, es muy útil ver los errores directamente.

Puedes añadir al inicio de tus scripts:

```php
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
```

Esto te ayudará a detectar fallos rápidamente.


#### Valida los datos de los formularios

Aunque sea una práctica inicial, es importante no confiar ciegamente en los datos recibidos.

Recomendaciones básicas:

* Comprobar que los campos no estén vacíos
* Limitar la longitud del nombre del jugador
* Evitar insertar directamente datos sin control en la base de datos


#### Separa la lógica de la presentación

Aunque no estamos usando un framework, intenta:

* No mezclar demasiado HTML con PHP
* Mantener el código ordenado
* Usar funciones si algo se repite

Esto facilitará el mantenimiento y comprensión del proyecto.


#### Comprueba la conexión con la base de datos antes de continuar

Antes de implementar el guardado de puntuaciones:

* Verifica que puedes conectar con la base de datos
* Comprueba que puedes insertar un registro manualmente
* Asegúrate de que la tabla está correctamente creada

Muchos errores vienen de una mala configuración inicial.


#### Usa nombres claros y coherentes

Evita nombres ambiguos o poco descriptivos.

Ejemplos:

* `guardar_puntuacion.php` mejor que `guardar.php`
* `conexion.php` mejor que `db.php` si no está claro
* `puntuaciones.php` mejor que `datos.php`


#### Mantén la estructura del proyecto ordenada

Respeta la organización de carpetas:

* `includes/` para cabecera y pie
* `css/` para estilos
* `js/` para scripts
* archivos PHP en la raíz del proyecto

Un proyecto ordenado es más fácil de entender y evaluar.


#### Prueba todos los casos

No te limites a probar solo cuando todo va bien.

Comprueba:

* Qué ocurre si no introduces nombre
* Qué pasa si se envía el formulario vacío
* Si se guardan correctamente varias puntuaciones
* Si se muestran ordenadas
* Si la aplicación sigue funcionando tras varios usos


#### Piensa como desarrollador, no solo como usuario

No se trata solo de que “funcione”, sino de que:

* esté bien estructurado
* sea comprensible
* sea mantenible

Este es el primer paso hacia el desarrollo de aplicaciones web reales.
