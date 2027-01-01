<?php

namespace Models;

use App\Core\Database;

final class Persona
{
    public function list(string $companyId, string $kind): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id,name,document_type,document_number,address,phone,email,active FROM people WHERE company_id=? AND kind=? ORDER BY name'
        );
        $stmt->execute([$companyId, $kind]);
        return $stmt->fetchAll();
    }

    public function create(string $companyId, string $kind, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO people(company_id,kind,name,document_type,document_number,address,phone,email) VALUES(?,?,?,?,?,?,?,?)'
        );
        $stmt->execute([
            $companyId,
            $kind,
            $data['name'],
            $data['document_type'] ?: null,
            $data['document_number'] ?: null,
            $data['address'] ?: null,
            $data['phone'] ?: null,
            $data['email'] ?: null,
        ]);
    }
}
