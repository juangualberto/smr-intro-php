# Buscaminas PHP

Solución modelo de la práctica de PHP para la optativa de SMR.

## Requisitos

- XAMPP para Windows con Apache y MySQL activos.
- PHP 8.2 o compatible.

## Instalación

1. Copiar la carpeta `buscaminas_php` dentro de `C:\xampp\htdocs\`.
2. Abrir `phpMyAdmin`.
3. Importar el archivo `sql/buscaminas.sql`.
4. Comprobar las credenciales en `includes/config.php`.
5. Acceder a `http://localhost/buscaminas_php/`.

## Credenciales por defecto

- Host: `127.0.0.1`
- Puerto: `3306`
- Base de datos: `buscaminas`
- Usuario: `root`
- Contraseña: vacía

## Estructura

- `index.php`: portada.
- `partida.php`: tablero del juego.
- `puntuaciones.php`: ranking desde MySQL.
- `guardar_puntuacion.php`: inserción de puntuaciones.
- `includes/`: configuración, funciones, cabecera y pie.
- `js/`: lógica del tablero en cliente.
- `sql/`: creación de la base de datos.
