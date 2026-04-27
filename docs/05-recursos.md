### Recursos necesarios

Para realizar esta práctica, el alumnado necesitará un conjunto de recursos técnicos y materiales de apoyo que le permitan preparar el entorno, adaptar el proyecto anterior y comprobar el funcionamiento completo de la aplicación.


#### Software necesario

Será necesario disponer de un equipo con sistema operativo Windows y, como mínimo, del siguiente software:

* **XAMPP** para Windows, que incluya:

  * Apache
  * PHP
  * MySQL o MariaDB
  * phpMyAdmin
* **Editor de código**, preferiblemente:

  * Visual Studio Code
  * Notepad++
  * otro editor similar
* **Navegador web actualizado**, por ejemplo:

  * Firefox
  * Google Chrome
  * Microsoft Edge


#### Entorno de desarrollo

El alumnado deberá tener preparado un entorno local funcional para ejecutar páginas PHP.

Esto implica:

* Tener instalado XAMPP
* Saber iniciar y detener los servicios de:

  * Apache
  * MySQL
* Guardar el proyecto dentro de la carpeta adecuada de publicación web, normalmente:

```text
C:\xampp\htdocs\buscaminas\
```

* Acceder al proyecto desde el navegador mediante una URL similar a:

```text
http://localhost/buscaminas/
```


#### Recursos del proyecto anterior

La práctica parte del proyecto del Buscaminas ya realizado en HTML, CSS y JavaScript, cuya estructura y archivos base se tomarán como punto de partida .

En particular, el alumnado reutilizará:

* La estructura visual general del juego
* Los estilos CSS
* La lógica del tablero en JavaScript
* El sistema de dificultades
* La organización previa del proyecto como referencia para la adaptación

Será necesario revisar especialmente:

* la estructura original del `index.html`
* el archivo de estilos `css/estilos.css`
* la lógica del tablero en `js/board.js`
* el control general del juego en `js/main.js`
* el sistema anterior de puntuaciones en `js/scores.js`


#### Conocimientos previos recomendados

Para abordar la tarea con garantías, el alumnado debería haber trabajado previamente:

* HTML5 básico
* CSS básico
* JavaScript básico
* estructura de carpetas en proyectos web
* uso de rutas relativas
* formularios HTML
* conceptos básicos de bases de datos relacionales

También se da por supuesto que ya conoce el funcionamiento general del Buscaminas desarrollado en la práctica anterior.


#### Recursos de apoyo teórico y técnico

Durante la realización de la tarea será útil disponer de materiales de consulta sobre:

* Sintaxis básica de PHP
* Variables, condicionales y bucles
* Funciones en PHP
* Métodos `GET` y `POST`
* conexión con MySQL mediante `MySQLi`
* instrucciones SQL básicas:

  * `CREATE DATABASE`
  * `CREATE TABLE`
  * `INSERT`
  * `SELECT`

También podrán utilizarse como referencia introductoria ejemplos de aplicaciones PHP reales, como:

* WordPress
* Moodle
* Joomla
* PrestaShop

No se pide utilizar estos sistemas, sino comprender que PHP se emplea en herramientas reales muy extendidas.


#### Archivos y estructura mínima esperada

El alumnado deberá trabajar, al menos, con una estructura similar a esta:

```text
buscaminas/
  index.php
  partida.php
  puntuaciones.php
  ayuda.php
  licencia.php
  guardar_puntuacion.php
  includes/
    header.php
    footer.php
  css/
    estilos.css
  js/
    board.js
    main.js
```

Podrá añadir más archivos si lo necesita, por ejemplo:

* `conexion.php`
* `funciones.php`
* `sql/`
* `docs/`

siempre que mantenga el orden y la claridad del proyecto.


#### Recursos para la base de datos

Será necesario disponer de una base de datos local creada en MySQL o MariaDB con una tabla para almacenar puntuaciones.

Como mínimo, se necesitará:

* una base de datos llamada `buscaminas`
* una tabla `puntuaciones`
* credenciales correctas de acceso en el entorno local

El alumnado deberá prestar especial atención a:

* usuario de la base de datos
* contraseña
* nombre de la base de datos
* puerto, si fuese distinto del habitual


#### Tiempo estimado y dedicación

Se recomienda abordar la práctica por fases, no intentar hacerlo todo de una vez.

Una secuencia razonable sería:

1. preparar el entorno
2. probar páginas PHP simples
3. crear `header.php` y `footer.php`
4. convertir las vistas a páginas PHP
5. conectar con la base de datos
6. implementar el guardado de puntuaciones
7. mostrar el ranking final
