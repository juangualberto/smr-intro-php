<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
$pageTitle = pageTitle('Ayuda');
require __DIR__ . '/includes/header.php';
?>

<main class="page">
  <section class="panel">
    <h1>Cómo jugar</h1>
    <ol>
      <li>Abre casillas con clic izquierdo.</li>
      <li>Marca sospechas con clic derecho.</li>
      <li>Los números indican cuántas minas hay alrededor.</li>
      <li>Ganas cuando descubres todas las casillas que no contienen minas.</li>
      <li>Al ganar podrás introducir tu nickname para guardar la puntuación.</li>
    </ol>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
