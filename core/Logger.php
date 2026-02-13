<?php

declare(strict_types=1);

namespace Core;

/**
 * Simple file logger. Writes to storage/logs.
 */
final class Logger
{
    private const LOG_LEVEL_WARNING = 'WARNING';
    private const LOG_LEVEL_ERROR = 'ERROR';

    private string $logPath;

    public function __construct(string $basePath)
    {
        $this->logPath = rtrim($basePath, DIRECTORY_SEPARATOR) . '/storage/logs/app.log';
    }

    public function warning(string $message, array $context = []): void
    {
        $this->log(self::LOG_LEVEL_WARNING, $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->log(self::LOG_LEVEL_ERROR, $message, $context);
    }

    private function log(string $level, string $message, array $context): void
    {
        $line = date('Y-m-d H:i:s') . ' [' . $level . '] ' . $message;
        if ($context !== []) {
            $line .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        }
        $line .= PHP_EOL;
        @file_put_contents($this->logPath, $line, FILE_APPEND | LOCK_EX);
    }
}
