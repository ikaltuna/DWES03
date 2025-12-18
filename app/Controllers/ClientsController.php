<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Repositories\ClientsRepository;
use App\Core\ResourceNotFoundException;
use App\Core\ValidationException;

final class ClientsController
{
    private ClientsRepository $repo;

    public function __construct()
    {
        $this->repo = new ClientsRepository();
    }

    public function index(Request $req, array $params): Response
    {
        return Response::ok('Listado de clientes', $this->repo->findAll(), 200);
    }

    public function show(Request $req, array $params): Response
    {
        $id = (string)($params['id'] ?? '');
        $item = $this->repo->findById($id);
        if ($item === null) throw new ResourceNotFoundException('Cliente no encontrado');
        return Response::ok('Cliente encontrado', $item, 200);
    }

    public function store(Request $req, array $params): Response
    {
        $data = $req->json();
        $errors = [];
        if (!isset($data['name']) || trim((string)$data['name']) === '') $errors[] = 'name es obligatorio';
    if (!isset($data['email']) || trim((string)$data['email']) === '') $errors[] = 'email es obligatorio';
        if (isset($data['email']) && !filter_var((string)$data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'email inválido';

        if ($errors) throw new ValidationException('Validación fallida', $errors);

        $created = $this->repo->create($data);
        return Response::ok('Cliente creado', $created, 201);
    }

    public function update(Request $req, array $params): Response
    {
        $id = (string)($params['id'] ?? '');
        $updated = $this->repo->update($id, $req->json());
        if ($updated === null) throw new ResourceNotFoundException('Cliente no encontrado (no se puede actualizar)');
        return Response::ok('Cliente actualizado', $updated, 200);
    }

    public function destroy(Request $req, array $params): Response
    {
        $id = (string)($params['id'] ?? '');
        $ok = $this->repo->delete($id);
        if (!$ok) throw new ResourceNotFoundException('Cliente no encontrado (no se puede eliminar)');
        return Response::ok('Cliente eliminado', null, 204);
    }
}
