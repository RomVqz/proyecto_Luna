<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Request;
use Core\Response;
use Core\View;

/**
 * Dashboard (home) for authenticated users.
 */
class DashboardController
{
    public function __construct(
        private Request $request,
        private Response $response,
        private string $basePath
    ) {
    }

    public function index(): Response
    {
        $body = View::render($this->basePath, 'dashboard/index', []);
        return $this->response->setBody($body);
    }
}
