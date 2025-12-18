<?php
declare(strict_types=1);

namespace App\Core;

final class ResourceNotFoundException extends HttpException
{
    public function __construct(string $message = 'Elemento no encontrado')
    {
        parent::__construct($message, 404);
    }
}
