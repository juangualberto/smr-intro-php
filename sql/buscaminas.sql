CREATE DATABASE IF NOT EXISTS buscaminas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE buscaminas;

CREATE USER 'buscaminas_user'@'localhost' IDENTIFIED BY 'buscaminas123';
GRANT ALL PRIVILEGES ON buscaminas.* TO 'buscaminas_user'@'localhost';

FLUSH PRIVILEGES;

CREATE TABLE IF NOT EXISTS puntuaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(30) NOT NULL,
  puntos INT NOT NULL,
  tiempo INT NOT NULL,
  dificultad VARCHAR(10) NOT NULL,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
