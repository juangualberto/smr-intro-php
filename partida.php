<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$difficultyKey = getDifficultyKey($_GET['dificultad'] ?? 'easy');
$difficulty = getDifficultyData($difficultyKey);
$pageTitle = pageTitle('Partida ' . $difficulty['label']);
require __DIR__ . '/includes/header.php';
?>

<main class="page" data-page="game" data-difficulty="<?= h($difficultyKey) ?>">
  <section class="hud" aria-label="Panel de control">
    <div class="counter-box">
      <span class="counter-label">Minas</span>
      <span id="minas" class="counter-value">0</span>
    </div>

    <button id="carita" class="face-button" type="button" title="Reiniciar partida">🙂</button>

    <div class="counter-box">
      <span class="counter-label">Tiempo</span>
      <span id="reloj" class="counter-value">0</span>
    </div>
  </section>

  <section class="panel">
    <h1 id="tituloPartida">Partida <?= h($difficulty['label']) ?></h1>
    <p id="estadoPartida" class="status-text">Partida en curso. ¡Suerte!</p>
    <div class="board-wrapper">
      <div id="tablero" class="board" role="grid" aria-label="Tablero del buscaminas"></div>
    </div>
  </section>
</main>

<dialog id="dialogoPuntuacion">
  <form id="formPuntuacion" method="POST" action="guardar_puntuacion.php" class="score-form">
    <h2>Has ganado</h2>
    <p>Introduce tu nickname para guardar la puntuación.</p>

    <label for="nombreJugador">Nombre</label>
    <input id="nombreJugador" name="nombre" type="text" maxlength="30" required>

    <input type="hidden" id="inputPuntos" name="puntos" value="0">
    <input type="hidden" id="inputTiempo" name="tiempo" value="0">
    <input type="hidden" id="inputDificultad" name="dificultad" value="<?= h($difficultyKey) ?>">

    <menu>
      <button id="cancelarGuardar" type="button">Cancelar</button>
      <button id="guardarPuntuacion" type="submit">Guardar</button>
    </menu>
  </form>
</dialog>

<script type="module" src="js/game.js"></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
