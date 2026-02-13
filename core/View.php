<?php

declare(strict_types=1);

namespace Core;

/**
 * Renders view file with data. Escape output in templates with e().
 */
final class View
{
    /**
     * @param array<string, mixed> $data
     */
    public static function render(string $basePath, string $viewPath, array $data = []): string
    {
        $file = $basePath . '/app/Views/' . ltrim($viewPath, '/') . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("View not found: {$viewPath}");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }

    /**
     * Escape for HTML output (ENT_QUOTES, UTF-8).
     */
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
