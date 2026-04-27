### 3. Enunciado

En este sprint final del proyecto, el equipo de desarrollo de **Poki Games** encarga a María la adaptación completa del buscaminas para convertirlo en una **aplicación web dinámica con PHP y base de datos**.

Partiendo de la versión ya implementada en HTML, CSS y JavaScript , se deberá evolucionar el proyecto siguiendo las siguientes fases.

## Fase 1. Preparación del entorno

Antes de comenzar con el desarrollo, es necesario disponer de un entorno que permita ejecutar PHP.

### Instalación de XAMPP en Windows

1. Abrir una terminal (PowerShell o CMD)

2. Buscar el paquete:

```bash
winget search xampp
```

3. Instalar XAMPP:

```bash
winget install ApacheFriends.Xampp.8.2
```

> Alternativamente, se puede descargar desde la web oficial: [https://www.apachefriends.org/](https://www.apachefriends.org/)


### Puesta en marcha del entorno

1. Abrir el panel de control de XAMPP

2. Iniciar los servicios:

   * Apache
   * MySQL

3. Verificar funcionamiento:

   * Abrir navegador
   * Acceder a: [http://localhost](http://localhost)


### Parada del entorno

* Detener Apache y MySQL cuando no se estén utilizando
* Evitar tener servicios activos innecesariamente


### Ubicación de los proyectos

Los archivos PHP deben almacenarse en:

```
C:\xampp\htdocs\
```

Ejemplo:

```
C:\xampp\htdocs\buscaminas\
```

Acceso desde navegador:

```
http://localhost/buscaminas/
```


## Fase 2. Introducción básica a PHP

Antes de adaptar el proyecto, se deberán realizar pequeñas pruebas para comprender el funcionamiento de PHP.

### Sintaxis básica

```php
<?php
  echo "Hola mundo";
?>
```


### Variables y tipos de datos

```php
<?php
  $nombre = "María";
  $puntos = 1500;
?>
```


### Estructuras de control

```php
<?php
  if ($puntos > 1000) {
    echo "Buen jugador";
  } else {
    echo "Sigue intentando";
  }
?>
```


### Funciones

```php
<?php
  function saludar($nombre) {
    return "Hola " . $nombre;
  }
?>
```


### Formularios (GET / POST)

```html
<form method="POST" action="guardar.php">
  <input type="text" name="nombre">
  <button type="submit">Enviar</button>
</form>
```

```php
<?php
  $nombre = $_POST['nombre'];
?>
```


### Conexión básica a base de datos (MySQLi)

```php
<?php
  $conexion = new mysqli("localhost", "root", "", "buscaminas");

  if ($conexion->connect_error) {
    die("Error de conexión");
  }
?>
```


## Fase 3. Adaptación del proyecto a PHP

### Reestructuración del proyecto

A partir del proyecto original:

```
src/
```

Se deberá crear una nueva estructura:

```
buscaminas/
  index.php
  partida.php
  puntuaciones.php
  ayuda.php
  licencia.php
  includes/
    header.php
    footer.php
  css/
  js/
```


### Creación de includes

#### header.php

* Contendrá:

  * `<head>`
  * `<header>`
  * Menú de navegación

Se obtiene a partir del código original del `index.html`.

#### footer.php

* Contendrá:

  * Cierre de `<body>` y `<html>`
  * Scripts necesarios


### Conversión de páginas

Cada sección del juego pasa a ser una página independiente:

| Sección original | Nueva página PHP |
| ---------------- | ---------------- |
| Inicio           | index.php        |
| Partida          | partida.php      |
| Puntuaciones     | puntuaciones.php |
| Ayuda            | ayuda.php        |
| Licencia         | licencia.php     |

Cada página deberá incluir:

```php
<?php include 'includes/header.php'; ?>

<!-- contenido -->

<?php include 'includes/footer.php'; ?>
```


### Adaptación del menú

El menú dejará de usar JavaScript para cambiar paneles y pasará a usar enlaces:

```html
<a href="index.php">Inicio</a>
<a href="partida.php?dificultad=easy">Fácil</a>
<a href="puntuaciones.php">Puntuaciones</a>
```


### Integración con JavaScript

* **NO se elimina JavaScript**
* El tablero seguirá generándose con JS
* PHP se encargará de:

  * Navegación
  * Procesamiento de datos
  * Persistencia



## Fase 4. Base de datos

### Creación de la base de datos

Nombre:

```
buscaminas
```

Tabla:

```sql
CREATE TABLE puntuaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(30),
  puntos INT,
  tiempo INT,
  dificultad VARCHAR(10),
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```


## Fase 5. Guardado de puntuaciones

### Formulario al ganar

Se adaptará el comportamiento actual:

* En lugar de `localStorage`
* Se enviará a PHP mediante POST

Ejemplo:

```html
<form method="POST" action="guardar_puntuacion.php">
  <input type="text" name="nombre" required>
  <input type="hidden" name="puntos">
  <input type="hidden" name="tiempo">
  <input type="hidden" name="dificultad">
  <button type="submit">Guardar</button>
</form>
```

### Script guardar_puntuacion.php

* Recibe datos
* Conecta con la base de datos
* Inserta registro


### Mostrar puntuaciones

En `puntuaciones.php`:

* Consulta a la base de datos
* Muestra resultados en tabla HTML


## Resultado final esperado

El alumno deberá entregar una aplicación que:

* Funciona en `http://localhost`
* Usa PHP correctamente
* Tiene estructura modular con includes
* Guarda puntuaciones en base de datos
* Muestra datos dinámicos en pantalla
* Mantiene la lógica del juego en JavaScript
