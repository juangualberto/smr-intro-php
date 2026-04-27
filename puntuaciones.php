<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle = pageTitle('Puntuaciones');
$message = null;
$messageType = 'info';
$scores = [];

try {
    $result = db()->query('SELECT nombre, puntos, tiempo, dificultad, fecha FROM puntuaciones ORDER BY puntos DESC, tiempo ASC, fecha ASC LIMIT 10');
    $scores = $result->fetch_all(MYSQLI_ASSOC);
} catch (Throwable $exception) {
    $messageType = 'error';
    $message = 'No se han podido cargar las puntuaciones. Comprueba la base de datos y la tabla puntuaciones.';
}

if (isset($_GET['saved']) && $_GET['saved'] === '1') {
    $messageType = 'success';
    $message = 'La puntuación se ha guardado correctamente.';
}

require __DIR__ . '/includes/header.php';
?>

<main class="page">
  <section class="panel">
    <h1>Puntuaciones</h1>
    <p>Clasificación general guardada en MySQL.</p>

    <?php if ($message !== null): ?>
      <p class="feedback feedback--<?= h($messageType) ?>"><?= h($message) ?></p>
    <?php endif; ?>

    <?php if ($scores === [] && $messageType !== 'error'): ?>
      <p>Todavía no hay puntuaciones guardadas.</p>
    <?php elseif ($scores !== []): ?>
      <div class="table-responsive">
        <table class="score-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Jugador</th>
              <th>Dificultad</th>
              <th>Puntos</th>
              <th>Tiempo</th>
              <th>Fecha</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($scores as $index => $score): ?>
              <tr>
                <td><?= $index + 1 ?></td>
                <td><?= h($score['nombre']) ?></td>
                <td><?= h(getDifficultyData($score['dificultad'])['label'] ?? $score['dificultad']) ?></td>
                <td><?= (int) $score['puntos'] ?></td>
                <td><?= (int) $score['tiempo'] ?> s</td>
                <td><?= h((string) $score['fecha']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
