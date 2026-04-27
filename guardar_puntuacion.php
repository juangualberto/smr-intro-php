<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: index.php');
    exit;
}

$nombre = trim((string) ($_POST['nombre'] ?? ''));
$nombre = $nombre !== '' ? mb_substr($nombre, 0, 30) : 'Anónimo';

$puntos = filter_input(INPUT_POST, 'puntos', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$tiempo = filter_input(INPUT_POST, 'tiempo', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$dificultad = getDifficultyKey($_POST['dificultad'] ?? 'easy');

if ($puntos === false || $tiempo === false) {
    header('Location: puntuaciones.php?error=1');
    exit;
}

try {
    $statement = db()->prepare('INSERT INTO puntuaciones (nombre, puntos, tiempo, dificultad) VALUES (?, ?, ?, ?)');
    $statement->bind_param('siis', $nombre, $puntos, $tiempo, $dificultad);
    $statement->execute();

    header('Location: puntuaciones.php?saved=1');
    exit;
} catch (Throwable $exception) {
    header('Location: puntuaciones.php?error=1');
    exit;
}
