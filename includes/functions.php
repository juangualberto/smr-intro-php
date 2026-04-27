<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function getDifficultyKey(?string $difficulty): string
{
    return array_key_exists((string) $difficulty, DIFFICULTIES) ? (string) $difficulty : 'easy';
}

function getDifficultyData(?string $difficulty): array
{
    return DIFFICULTIES[getDifficultyKey($difficulty)];
}

function currentPage(): string
{
    return basename(parse_url($_SERVER['PHP_SELF'] ?? '', PHP_URL_PATH) ?: 'index.php');
}

function pageTitle(string $title = 'Buscaminas PHP'): string
{
    return $title . ' - Buscaminas PHP';
}
