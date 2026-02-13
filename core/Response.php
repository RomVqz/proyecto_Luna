<?php

declare(strict_types=1);

namespace Core;

/**
 * HTTP response: headers and body. Applies security headers before send.
 */
final class Response
{
    private int $statusCode = 200;
    /** @var array<string, string> */
    private array $headers = [];
    private string $body = '';

    public function setStatusCode(int $code): self
    {
        $this->statusCode = $code;
        return $this;
    }

    public function setHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    public function setBody(string $body): self
    {
        $this->body = $body;
        return $this;
    }

    /**
     * Apply security headers (X-Frame-Options, X-Content-Type-Options, etc.).
     */
    public function withSecurityHeaders(bool $isProduction): self
    {
        $this->setHeader('X-Frame-Options', 'DENY');
        $this->setHeader('X-Content-Type-Options', 'nosniff');
        $this->setHeader('Content-Security-Policy', "default-src 'self'");
        if ($isProduction) {
            $this->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }
        return $this;
    }

    public function redirect(string $url, int $statusCode = 302): self
    {
        $this->statusCode = $statusCode;
        $this->setHeader('Location', $url);
        $this->body = '';
        return $this;
    }

    public function send(): void
    {
        if (headers_sent()) {
            return;
        }

        http_response_code($this->statusCode);
        foreach ($this->headers as $name => $value) {
            header("{$name}: {$value}", true, $this->statusCode);
        }
        if ($this->body !== '') {
            echo $this->body;
        }
    }
}
