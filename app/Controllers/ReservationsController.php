<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Repositories\ReservationsRepository;
use App\Core\ResourceNotFoundException;
use App\Core\ValidationException;

final class ReservationsController
{
    private ReservationsRepository $repo;

    public function __construct()
    {
        $this->repo = new ReservationsRepository();
    }

    public function index(Request $req, array $params): Response
    {
        return Response::ok('Listado de reservas', $this->repo->findAll(), 200);
    }

    public function show(Request $req, array $params): Response
    {
        $id = (string)($params['id'] ?? '');
        $item = $this->repo->findById($id);
        if ($item === null) throw new ResourceNotFoundException('Reserva no encontrado');
        return Response::ok('Reserva encontrado', $item, 200);
    }

    public function store(Request $req, array $params): Response
    {
        $data = $req->json();
        $errors = [];
        if (!isset($data['client_id']) || trim((string)$data['client_id']) === '') $errors[] = 'client_id es obligatorio';
    if (!isset($data['service_id']) || trim((string)$data['service_id']) === '') $errors[] = 'service_id es obligatorio';
    if (!isset($data['start_at']) || trim((string)$data['start_at']) === '') $errors[] = 'start_at es obligatorio';
        if (isset($data['status']) && !in_array($data['status'], ['pending','confirmed','cancelled'], true)) $errors[]='status debe ser pending|confirmed|cancelled';

        if ($errors) throw new ValidationException('Validación fallida', $errors);

        $created = $this->repo->create($data);
        return Response::ok('Reserva creado', $created, 201);
    }

    public function update(Request $req, array $params): Response
    {
        $id = (string)($params['id'] ?? '');
        $updated = $this->repo->update($id, $req->json());
        if ($updated === null) throw new ResourceNotFoundException('Reserva no encontrado (no se puede actualizar)');
        return Response::ok('Reserva actualizado', $updated, 200);
    }

    public function destroy(Request $req, array $params): Response
    {
        $id = (string)($params['id'] ?? '');
        $ok = $this->repo->delete($id);
        if (!$ok) throw new ResourceNotFoundException('Reserva no encontrado (no se puede eliminar)');
        return Response::ok('Reserva eliminado', null, 204);
    }
}
