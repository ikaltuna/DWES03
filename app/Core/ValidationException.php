<?php
declare(strict_types=1);

namespace App\Core;

final class ValidationException extends HttpException
{
    public function __construct(string $message = 'Datos inválidos', public readonly array $errors = [])
    {
        parent::__construct($message, 422);
    }
}
