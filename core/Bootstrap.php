<?php

declare(strict_types=1);

namespace Core;

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Models\UserAdmin;
use Core\Logger;
use Core\Middleware\AuthMiddleware;
use Core\Session;

/**
 * Application bootstrap: load env, config, create Request, Response, Router, PDO.
 */
final class Bootstrap
{
    private string $basePath;

    public function __construct(string $basePath)
    {
        $this->basePath = $basePath;
    }

    public function run(): void
    {
        EnvLoader::load($this->basePath);

        $config = require $this->basePath . '/config/app.php';
        date_default_timezone_set($config['timezone']);
        Session::start($config['env'] === 'production');

        $request = new Request();
        $response = new Response();
        $routes = require $this->basePath . '/config/routes.php';
        $router = new Router($routes);
        $pdo = Database::connect($this->basePath);

        $match = $router->match($request);
        if ($match === null) {
            $response->setStatusCode(404)->setBody('Not Found');
            $response->withSecurityHeaders($config['env'] === 'production');
            $response->send();
            return;
        }

        [$controllerClass, $actionName, $params] = $match;
        if ($this->isProtectedPath($request->getPath())) {
            $authResponse = AuthMiddleware::handle($request, $response);
            if ($authResponse !== null) {
                $authResponse->withSecurityHeaders($config['env'] === 'production');
                $authResponse->send();
                return;
            }
        }
        $controller = $this->buildController($controllerClass, $request, $response, $pdo);
        $result = $controller->$actionName();

        if ($result instanceof Response) {
            $result->withSecurityHeaders($config['env'] === 'production');
            $result->send();
        }
    }

    /**
     * @param class-string $controllerClass
     */
    private function buildController(string $controllerClass, Request $request, Response $response, \PDO $pdo): object
    {
        if ($controllerClass === AuthController::class) {
            return new AuthController(
                $request,
                $response,
                new UserAdmin($pdo),
                $this->basePath,
                new Logger($this->basePath)
            );
        }
        if ($controllerClass === DashboardController::class) {
            return new DashboardController($request, $response, $this->basePath);
        }
        return new $controllerClass($request, $response);
    }

    private function isProtectedPath(string $path): bool
    {
        $path = rtrim($path, '/') ?: '/';
        $protected = ['/'];
        return in_array($path, $protected, true);
    }
}
