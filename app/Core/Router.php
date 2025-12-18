<?php
declare(strict_types=1);

namespace App\Core;

use App\Http\Request;
use App\Http\Response;

final class Router
{
    private array $routes = ['GET'=>[], 'POST'=>[], 'PUT'=>[], 'DELETE'=>[]];

    public function get(string $path, string $handler): void { $this->add('GET', $path, $handler); }
    public function post(string $path, string $handler): void { $this->add('POST', $path, $handler); }
    public function put(string $path, string $handler): void { $this->add('PUT', $path, $handler); }
    public function delete(string $path, string $handler): void { $this->add('DELETE', $path, $handler); }

    private function add(string $method, string $path, string $handler): void
    {
        $keys = [];
        $regex = preg_replace_callback('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', function($m) use (&$keys) {
            $keys[] = $m[1];
            return '([^/]+)';
        }, $path);

        $this->routes[$method][] = [
            'pattern' => '#^' . $regex . '$#',
            'keys' => $keys,
            'handler' => $handler,
        ];
    }

    public function dispatch(Request $req): Response
    {
        $method = $req->method();
        $path = $req->path();

        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['pattern'], $path, $matches)) {
                array_shift($matches);
                $params = [];
                foreach ($route['keys'] as $i => $k) $params[$k] = $matches[$i] ?? null;

                [$class, $action] = explode('@', $route['handler']);
                if (!class_exists($class) || !method_exists($class, $action)) {
                    throw new HttpException('Handler inválido', 500);
                }

                $controller = new $class();
                return $controller->$action($req, $params);
            }
        }

        throw new RouteNotFoundException();
    }
}
