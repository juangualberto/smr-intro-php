<?php

declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'buscaminas';
const DB_USER = 'root';
const DB_PASS = '';

const DIFFICULTIES = [
    'easy' => [
        'rows' => 8,
        'columns' => 8,
        'mines' => 5,
        'label' => 'Fácil',
    ],
    'medium' => [
        'rows' => 12,
        'columns' => 12,
        'mines' => 24,
        'label' => 'Normal',
    ],
    'hard' => [
        'rows' => 16,
        'columns' => 16,
        'mines' => 40,
        'label' => 'Difícil',
    ],
];
