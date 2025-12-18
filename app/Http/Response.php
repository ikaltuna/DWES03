<?php
declare(strict_types=1);

namespace App\Http;

final class Response
{
    private int $code;
    private array $headers;
    private array $payload;

    public function __construct(array $payload, int $code = 200, array $headers = [])
    {
        $this->payload = $payload;
        $this->code = $code;
        $this->headers = $headers + ['Content-Type' => 'application/json; charset=utf-8'];
    }

    public static function ok(string $message, $data = null, int $code = 200): self
    {
        $payload = [
            'status'  => ($code >= 200 && $code < 300) ? 'success' : 'error',
            'code'    => $code,
            'message' => $message,
        ];
        if ($data !== null) $payload['data'] = $data;
        return new self($payload, $code);
    }

    public static function error(string $message, int $code, $data = null): self
    {
        $payload = [
            'status'  => 'error',
            'code'    => $code,
            'message' => $message,
        ];
        if ($data !== null) $payload['data'] = $data;
        return new self($payload, $code);
    }

    public function send(): void
    {
        http_response_code($this->code);
        foreach ($this->headers as $k => $v) header($k . ': ' . $v);
        if ($this->code === 204) return;
        echo json_encode($this->payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
