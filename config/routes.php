<?php

declare(strict_types=1);

/**
 * Route definitions: method + path => [controller, action].
 * Paths are normalized (leading slash, no trailing slash except for root).
 */
return [
    'GET' => [
        '/' => [\App\Controllers\DashboardController::class, 'index'],
        '/login' => [\App\Controllers\AuthController::class, 'showLogin'],
        '/logout' => [\App\Controllers\AuthController::class, 'logout'],
    ],
    'POST' => [
        '/login' => [\App\Controllers\AuthController::class, 'login'],
    ],
];
