<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Repositories\ServicesRepository;
use App\Core\ResourceNotFoundException;
use App\Core\ValidationException;

final class ServicesController
{
    private ServicesRepository $repo;

    public function __construct()
    {
        $this->repo = new ServicesRepository();
    }

    public function index(Request $req, array $params): Response
    {
        return Response::ok('Listado de servicios', $this->repo->findAll(), 200);
    }

    public function show(Request $req, array $params): Response
    {
        $id = (string)($params['id'] ?? '');
        $item = $this->repo->findById($id);
        if ($item === null) throw new ResourceNotFoundException('Servicio no encontrado');
        return Response::ok('Servicio encontrado', $item, 200);
    }

    public function store(Request $req, array $params): Response
    {
        $data = $req->json();
        $errors = [];
        if (!isset($data['name']) || trim((string)$data['name']) === '') $errors[] = 'name es obligatorio';
    if (!isset($data['duration_minutes']) || trim((string)$data['duration_minutes']) === '') $errors[] = 'duration_minutes es obligatorio';
    if (!isset($data['price_eur']) || trim((string)$data['price_eur']) === '') $errors[] = 'price_eur es obligatorio';
        if (isset($data['duration_minutes']) && (!is_numeric($data['duration_minutes']) || (int)$data['duration_minutes']<=0)) $errors[]='duration_minutes debe ser > 0';
    if (isset($data['price_eur']) && (!is_numeric($data['price_eur']) || (float)$data['price_eur']<0)) $errors[]='price_eur debe ser >= 0';

        if ($errors) throw new ValidationException('Validación fallida', $errors);

        $created = $this->repo->create($data);
        return Response::ok('Servicio creado', $created, 201);
    }

    public function update(Request $req, array $params): Response
    {
        $id = (string)($params['id'] ?? '');
        $updated = $this->repo->update($id, $req->json());
        if ($updated === null) throw new ResourceNotFoundException('Servicio no encontrado (no se puede actualizar)');
        return Response::ok('Servicio actualizado', $updated, 200);
    }

    public function destroy(Request $req, array $params): Response
    {
        $id = (string)($params['id'] ?? '');
        $ok = $this->repo->delete($id);
        if (!$ok) throw new ResourceNotFoundException('Servicio no encontrado (no se puede eliminar)');
        return Response::ok('Servicio eliminado', null, 204);
    }
}
