<?php

declare(strict_types=1);

namespace App\Models;


class SpeciesModel extends BaseModel
{
    public function findAll(): array
    {
        return $this->db->fetchAll('SELECT * FROM species ORDER BY name ASC');
    }

    public function findById(int $id): array|false
    {
        return $this->db->fetchOne('SELECT * FROM species WHERE id = :id LIMIT 1', [':id' => $id]);
    }
}
