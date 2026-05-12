<?php

declare(strict_types=1);

namespace App\Models;


class AdoptionModel extends BaseModel
{
    public function findAll(array $filters = []): array
    {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['status'])) {
            $where[]  = 'ad.status = :status';
            $params[':status'] = $filters['status'];
        }

        $whereStr = implode(' AND ', $where);
        $sql = "SELECT ad.*, a.name AS animal_name, a.photo AS animal_photo,
                       s.name AS species_name
                FROM adoptions ad
                JOIN animals a ON a.id = ad.animal_id
                JOIN species s ON s.id = a.species_id
                WHERE {$whereStr}
                ORDER BY ad.created_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    public function findById(int $id): array|false
    {
        $sql = "SELECT ad.*, a.name AS animal_name, a.photo AS animal_photo
                FROM adoptions ad
                JOIN animals a ON a.id = ad.animal_id
                WHERE ad.id = :id LIMIT 1";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }

    public function findByAnimal(int $animalId): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM adoptions WHERE animal_id = :id ORDER BY created_at DESC',
            [':id' => $animalId]
        );
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO adoptions (animal_id, first_name, last_name, email, phone, address, message)
                VALUES (:animal_id, :first_name, :last_name, :email, :phone, :address, :message)";
        $this->db->query($sql, [
            ':animal_id'  => (int) $data['animal_id'],
            ':first_name' => $data['first_name'],
            ':last_name'  => $data['last_name'],
            ':email'      => $data['email'],
            ':phone'      => $data['phone']   ?? null,
            ':address'    => $data['address'] ?? null,
            ':message'    => $data['message'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status, int $processedBy): bool
    {
        $stmt = $this->db->query(
            "UPDATE adoptions SET status = :s, processed_by = :p, processed_at = NOW() WHERE id = :id",
            [':s' => $status, ':p' => $processedBy, ':id' => $id]
        );
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->query('DELETE FROM adoptions WHERE id = :id', [':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function countByStatus(): array
    {
        $rows = $this->db->fetchAll(
            "SELECT status, COUNT(*) AS cnt FROM adoptions GROUP BY status"
        );
        $result = [];
        foreach ($rows as $row) {
            $result[$row['status']] = (int) $row['cnt'];
        }
        return $result;
    }
}
