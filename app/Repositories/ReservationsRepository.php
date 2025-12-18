<?php
declare(strict_types=1);

namespace App\Repositories;

final class ReservationsRepository
{
    private string $file;

    public function __construct()
    {
        $this->file = __DIR__ . '/../../storage/reservations.csv';
        if (!file_exists($this->file)) {
            file_put_contents($this->file, "id,client_id,service_id,start_at,notes,status,created_at,updated_at\n");
        }
    }

    public function findAll(): array
    {
        $rows = [];
        if (($h = fopen($this->file, 'r')) !== false) {
            $header = fgetcsv($h);
            if (!is_array($header)) { fclose($h); return []; }
            while (($data = fgetcsv($h)) !== false) {
                $row = array_combine($header, $data);
                if (is_array($row)) $rows[] = $row;
            }
            fclose($h);
        }
        return $rows;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->findAll() as $row) if (($row['id'] ?? '') === $id) return $row;
        return null;
    }

    public function create(array $data): array
    {
        $rows = $this->findAll();
        $id = 'rs_' . str_pad((string)(count($rows) + 1), 5, '0', STR_PAD_LEFT);
        $now = gmdate('c');

        $record = ['id' => $id];
        foreach (['id', 'client_id', 'service_id', 'start_at', 'notes', 'status', 'created_at', 'updated_at'] as $col) {
            if ($col === 'id') continue;
            if ($col === 'created_at' || $col === 'updated_at') continue;
            $record[$col] = isset($data[$col]) ? (string)$data[$col] : '';
        }
        if (in_array('created_at', ['id', 'client_id', 'service_id', 'start_at', 'notes', 'status', 'created_at', 'updated_at'], true)) $record['created_at'] = $now;
        if (in_array('updated_at', ['id', 'client_id', 'service_id', 'start_at', 'notes', 'status', 'created_at', 'updated_at'], true)) $record['updated_at'] = $now;

        $h = fopen($this->file, 'a');
        fputcsv($h, $record);
        fclose($h);

        return $record;
    }

    public function update(string $id, array $data): ?array
    {
        $rows = $this->findAll();
        $updated = null;

        $h = fopen($this->file, 'w');
        fputcsv($h, ['id', 'client_id', 'service_id', 'start_at', 'notes', 'status', 'created_at', 'updated_at']);

        foreach ($rows as $row) {
            if (($row['id'] ?? '') === $id) {
                foreach ($data as $k => $v) {
                    if ($k === 'id') continue;
                    if (array_key_exists($k, $row)) $row[$k] = (string)$v;
                }
                if (array_key_exists('updated_at', $row)) $row['updated_at'] = gmdate('c');
                $updated = $row;
            }
            fputcsv($h, $row);
        }
        fclose($h);

        return $updated;
    }

    public function delete(string $id): bool
    {
        $rows = $this->findAll();
        $found = false;

        $h = fopen($this->file, 'w');
        fputcsv($h, ['id', 'client_id', 'service_id', 'start_at', 'notes', 'status', 'created_at', 'updated_at']);

        foreach ($rows as $row) {
            if (($row['id'] ?? '') === $id) {
                if (array_key_exists('is_active', $row)) {
                    $row['is_active'] = '0';
                } else {
                    $found = true;
                    continue;
                }
                if (array_key_exists('updated_at', $row)) $row['updated_at'] = gmdate('c');
                $found = true;
            }
            fputcsv($h, $row);
        }
        fclose($h);

        return $found;
    }
}
