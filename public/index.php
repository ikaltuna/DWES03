<?php
declare(strict_types=1);

require __DIR__ . '/../config/bootstrap.php';

use App\Http\Request;
use App\Http\Response;
use App\Core\Router;
use App\Core\HttpException;
use App\Core\ValidationException;

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Accept');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$request = Request::fromGlobals();
$router  = new Router();

// BOOKLY: CLIENTS
$router->get('/api/v1/clients', 'App\\Controllers\\ClientsController@index');
$router->get('/api/v1/clients/{id}', 'App\\Controllers\\ClientsController@show');
$router->post('/api/v1/clients', 'App\\Controllers\\ClientsController@store');
$router->put('/api/v1/clients/{id}', 'App\\Controllers\\ClientsController@update');
$router->delete('/api/v1/clients/{id}', 'App\\Controllers\\ClientsController@destroy');

// BOOKLY: SERVICES
$router->get('/api/v1/services', 'App\\Controllers\\ServicesController@index');
$router->get('/api/v1/services/{id}', 'App\\Controllers\\ServicesController@show');
$router->post('/api/v1/services', 'App\\Controllers\\ServicesController@store');
$router->put('/api/v1/services/{id}', 'App\\Controllers\\ServicesController@update');
$router->delete('/api/v1/services/{id}', 'App\\Controllers\\ServicesController@destroy');

// BOOKLY: RESERVATIONS
$router->get('/api/v1/reservations', 'App\\Controllers\\ReservationsController@index');
$router->get('/api/v1/reservations/{id}', 'App\\Controllers\\ReservationsController@show');
$router->post('/api/v1/reservations', 'App\\Controllers\\ReservationsController@store');
$router->put('/api/v1/reservations/{id}', 'App\\Controllers\\ReservationsController@update');
$router->delete('/api/v1/reservations/{id}', 'App\\Controllers\\ReservationsController@destroy');

try {
    $response = $router->dispatch($request);
} catch (ValidationException $e) {
    $response = Response::error($e->getMessage(), $e->statusCode, ['errors' => $e->errors]);
} catch (HttpException $e) {
    $response = Response::error($e->getMessage(), $e->statusCode);
} catch (Throwable $e) {
    $response = Response::error('Error interno del servidor', 500);
}

$response->send();
