<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
$pageTitle = pageTitle('Inicio');
require __DIR__ . '/includes/header.php';
?>

<main class="page">
  <section class="panel">
    <h1>Inicio</h1>
    <p>Bienvenido al Buscaminas en versión PHP. En esta adaptación, JavaScript sigue encargándose del tablero, pero PHP organiza las páginas, procesa formularios y muestra las puntuaciones guardadas en la base de datos.</p>
    <p>Elige una dificultad en el menú superior para comenzar una nueva partida.</p>

    <div class="card-grid">
      <article class="card">
        <h2>Tecnologías</h2>
        <p>PHP, MySQL, HTML, CSS y JavaScript moderno con módulos ES.</p>
      </article>
      <article class="card">
        <h2>Objetivo</h2>
        <p>Descubrir todas las casillas seguras sin activar ninguna mina.</p>
      </article>
      <article class="card">
        <h2>Puntuaciones</h2>
        <p>Cuando ganes, podrás introducir tu nickname y guardar tu resultado en la base de datos.</p>
      </article>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
