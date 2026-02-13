<?php

declare(strict_types=1);

/**
 * Front Controller: single entry point for all HTTP requests.
 */

$basePath = dirname(__DIR__);

require $basePath . '/vendor/autoload.php';

try {
    $bootstrap = new \Core\Bootstrap($basePath);
    $bootstrap->run();
} catch (\Throwable $e) {
    \Core\EnvLoader::load($basePath);
    $config = require $basePath . '/config/app.php';
    $logger = new \Core\Logger($basePath);
    $logger->error($e->getMessage(), ['trace' => $e->getTraceAsString()]);

    if ($config['debug']) {
        throw $e;
    }

    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=UTF-8');
    }
    echo 'Error interno.';
}
