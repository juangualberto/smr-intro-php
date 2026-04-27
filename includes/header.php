<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? pageTitle();
$currentPage = currentPage();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="author" content="Juan Gualberto">
  <title><?= h($pageTitle) ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css"
    integrity="sha512-2bBQCjcnw658Lho4nlXJcc6WkV/UxpE/sAokbXPxQNGqmNdQrWqtw26Ns9kFF/yG792pKR1Sx8/Y1Lf1XN4GKA=="
    crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Buscaminas</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarBuscaminas" aria-controls="navbarBuscaminas" aria-expanded="false" aria-label="Mostrar navegación">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarBuscaminas">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Inicio</a></li>
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'partida.php' && (($_GET['dificultad'] ?? '') === 'easy') ? 'active' : '' ?>" href="partida.php?dificultad=easy">Fácil</a></li>
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'partida.php' && (($_GET['dificultad'] ?? '') === 'medium') ? 'active' : '' ?>" href="partida.php?dificultad=medium">Normal</a></li>
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'partida.php' && (($_GET['dificultad'] ?? '') === 'hard') ? 'active' : '' ?>" href="partida.php?dificultad=hard">Difícil</a></li>
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'puntuaciones.php' ? 'active' : '' ?>" href="puntuaciones.php">Puntuaciones</a></li>
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'ayuda.php' ? 'active' : '' ?>" href="ayuda.php">Ayuda</a></li>
            <li class="nav-item"><a class="nav-link <?= $currentPage === 'licencia.php' ? 'active' : '' ?>" href="licencia.php">Licencia</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
