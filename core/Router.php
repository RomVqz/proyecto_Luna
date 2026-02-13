<?php

declare(strict_types=1);

namespace Core;

/**
 * Resolves Request to controller class, action name and route params.
 */
final class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $routes;

    /**
     * @param array<string, array<string, array{0: class-string, 1: string}>> $routes
     */
    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    /**
     * Returns [controllerClass, actionName, params] or null if no match.
     *
     * @return array{0: class-string, 1: string, 2: array<string, string>}|null
     */
    public function match(Request $request): ?array
    {
        $method = $request->getMethod();
        $path = $this->normalizePath($request->getPath());

        if (!isset($this->routes[$method])) {
            return null;
        }

        $methodRoutes = $this->routes[$method];
        if (isset($methodRoutes[$path])) {
            $handler = $methodRoutes[$path];
            return [$handler[0], $handler[1], []];
        }

        return null;
    }

    private function normalizePath(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '' ? '/' : $path;
    }
}
