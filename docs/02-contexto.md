# Contexto

El equipo de desarrollo de **Poki Games** trabaja con una arquitectura web más cercana a entornos profesionales reales, donde el navegador ya no es el único responsable de la lógica de la aplicación.

Hasta ahora, el buscaminas se ejecutaba completamente en el lado del cliente:

* El HTML definía la estructura
* El CSS el diseño
* El JavaScript gestionaba:

  * La lógica del juego
  * La navegación entre paneles
  * El almacenamiento de puntuaciones mediante `localStorage`

Tal como se observa en la versión anterior del proyecto , todo el sistema funcionaba dentro de una única página (`index.html`), lo que se conoce como una **Single Page Application (SPA)**.


### Cambio de enfoque

En este sprint, el equipo decide adoptar un enfoque distinto:

* El servidor pasa a tener un papel activo
* Se introduce **PHP como lenguaje de scripting en el servidor**
* Se utiliza una **base de datos MySQL/MariaDB** para almacenar información persistente

Esto implica varios cambios importantes:

#### 1. De SPA a aplicación multipágina

En lugar de tener una única página que cambia dinámicamente con JavaScript:

* Cada sección (inicio, partida, puntuaciones, ayuda, etc.) será una **página PHP independiente**
* El navegador realizará nuevas peticiones al servidor en cada navegación

#### 2. Introducción de PHP

PHP se ejecuta en el servidor, no en el navegador:

* El servidor procesa el archivo `.php`
* Genera HTML como resultado
* El navegador solo recibe ese HTML ya renderizado

Esto implica que el alumno deja de ver directamente el HTML final y trabaja con código mixto:

```php
<?php
  echo "<h1>Hola mundo</h1>";
?>
```

#### 3. Reutilización de código con includes

Para evitar duplicar código en todas las páginas:

* Se crea una carpeta `includes/`
* Se separa la estructura común:

  * `header.php` (cabecera y menú)
  * `footer.php` (pie de página)

Cada página incluirá estos elementos:

```php
<?php include 'includes/header.php'; ?>

<!-- contenido específico -->

<?php include 'includes/footer.php'; ?>
```

Este enfoque es fundamental en desarrollo web profesional.


### Persistencia de datos

Uno de los cambios más relevantes es el paso de:

* `localStorage` (datos en el navegador)

a:

* **Base de datos en servidor (MySQL)**

Las puntuaciones ya no dependerán del dispositivo del usuario, sino que estarán disponibles globalmente.

El flujo será:

1. El usuario gana la partida
2. Se muestra un formulario para introducir el nombre
3. Se envían los datos al servidor (POST)
4. PHP procesa la información
5. Se almacena en la base de datos
6. Se muestran las puntuaciones actualizadas


### Entorno de trabajo

Para poder ejecutar PHP en local, se utilizará un entorno como:

* **XAMPP en Windows**

Este entorno incluye:

* Servidor web Apache
* Intérprete PHP
* Servidor de base de datos MySQL/MariaDB
* Herramientas como phpMyAdmin

El alumnado trabajará en local, simulando un entorno real de servidor web.


### Relación con el mundo profesional

Este cambio conecta directamente con tecnologías y sistemas ampliamente utilizados:

* CMS como WordPress, Joomla o Moodle
* Aplicaciones empresariales basadas en PHP
* Arquitecturas cliente-servidor reales
* Bases de datos relacionales

Además, introduce conceptos clave que serán fundamentales en unidades posteriores:

* Separación de capas
* Acceso a datos
* Validación de formularios
* Seguridad básica

