<?php
declare(strict_types=1);

namespace App\Http;

final class Request
{
    private string $method;
    private string $path;
    private string $rawBody;

    public function __construct(string $method, string $path, string $rawBody)
    {
        $this->method = strtoupper($method);
        $this->path = $path;
        $this->rawBody = $rawBody;
    }

    public static function fromGlobals(): self
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = strtok($uri, '?') ?: '/';

        // Ajuste para subcarpeta en XAMPP (cambia "dwes03" si tu carpeta se llama distinto)
        $base = '/dwes03/public';
        if (function_exists('str_starts_with') && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base)) ?: '/';
        }

        $rawBody = file_get_contents('php://input') ?: '';
        return new self($method, $path, $rawBody);
    }

    public function method(): string { return $this->method; }
    public function path(): string { return $this->path; }

    public function json(): array
    {
        if (trim($this->rawBody) === '') return [];
        $decoded = json_decode($this->rawBody, true);
        return is_array($decoded) ? $decoded : [];
    }
}
