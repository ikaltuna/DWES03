<?php
declare(strict_types=1);

namespace App\Core;

final class RouteNotFoundException extends HttpException
{
    public function __construct(string $message = 'Ruta no definida')
    {
        parent::__construct($message, 404);
    }
}
