<?php

declare(strict_types=1);

namespace Core;

/**
 * Immutable HTTP request representation (method, URI, GET/POST).
 */
final class Request
{
    private string $method;
    private string $uri;
    private string $path;
    /** @var array<string, string> */
    private array $query;
    /** @var array<string, mixed> */
    private array $post;

    public function __construct()
    {
        $this->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $this->uri = $_SERVER['REQUEST_URI'] ?? '/';
        $parts = parse_url($this->uri);
        $this->path = $parts['path'] ?? '/';
        $this->path = '/' . trim($this->path, '/');
        if ($this->path === '') {
            $this->path = '/';
        }
        parse_str($parts['query'] ?? '', $this->query);
        $this->post = $_POST;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getUri(): string
    {
        return $this->uri;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * @return array<string, string>
     */
    public function getQuery(): array
    {
        return $this->query;
    }

    public function getQueryParam(string $key, string $default = ''): string
    {
        return $this->query[$key] ?? $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function getPost(): array
    {
        return $this->post;
    }

    public function getPostParam(string $key, string $default = ''): string
    {
        $value = $this->post[$key] ?? $default;
        return is_string($value) ? $value : $default;
    }

    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    public function isGet(): bool
    {
        return $this->method === 'GET';
    }
}
