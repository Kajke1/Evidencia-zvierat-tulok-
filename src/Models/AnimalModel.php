<?php

declare(strict_types=1);

namespace App\Models;


class AnimalModel extends BaseModel
{

    public function findAll(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['status'])) {
            $where[]  = 'a.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['species_id'])) {
            $where[]  = 'a.species_id = :species_id';
            $params[':species_id'] = (int) $filters['species_id'];
        }
        if (!empty($filters['gender'])) {
            $where[]  = 'a.gender = :gender';
            $params[':gender'] = $filters['gender'];
        }
        if (!empty($filters['search'])) {
            $where[]  = 'MATCH(a.name, a.breed, a.description) AGAINST (:search IN BOOLEAN MODE)';
            $params[':search'] = $filters['search'] . '*';
        }

        $whereStr = implode(' AND ', $where);

        $sql = "SELECT a.*, s.name AS species_name, s.icon AS species_icon
                FROM animals a
                JOIN species s ON s.id = a.species_id
                WHERE {$whereStr}
                ORDER BY a.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->getPdo()->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit',  $limit,  \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(array $filters = []): int
    {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['status'])) {
            $where[]  = 'a.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['species_id'])) {
            $where[]  = 'a.species_id = :species_id';
            $params[':species_id'] = (int) $filters['species_id'];
        }
        if (!empty($filters['gender'])) {
            $where[]  = 'a.gender = :gender';
            $params[':gender'] = $filters['gender'];
        }
        if (!empty($filters['search'])) {
            $where[]  = 'MATCH(a.name, a.breed, a.description) AGAINST (:search IN BOOLEAN MODE)';
            $params[':search'] = $filters['search'] . '*';
        }

        $whereStr = implode(' AND ', $where);
        $sql = "SELECT COUNT(*) FROM animals a WHERE {$whereStr}";
        return (int) $this->db->fetchOne($sql, $params)['COUNT(*)'];
    }

    public function findById(int $id): array|false
    {
        $sql = "SELECT a.*, s.name AS species_name, s.icon AS species_icon
                FROM animals a
                JOIN species s ON s.id = a.species_id
                WHERE a.id = :id
                LIMIT 1";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }

    public function findByStatus(string $status, int $limit = 6): array
    {
        return $this->findAll(['status' => $status], $limit, 0);
    }

    public function getStats(): array
    {
        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(status = 'available') AS available,
                    SUM(status = 'adopted')   AS adopted,
                    SUM(status = 'reserved')  AS reserved,
                    SUM(status = 'quarantine') AS quarantine
                FROM animals";
        return $this->db->fetchOne($sql, []);
    }


    public function create(array $data): int
    {
        $sql = "INSERT INTO animals
                    (name, species_id, breed, age_years, age_months, gender, size, color,
                     description, health_status, vaccinated, neutered, microchipped,
                     status, intake_date, photo, created_by)
                VALUES
                    (:name, :species_id, :breed, :age_years, :age_months, :gender, :size, :color,
                     :description, :health_status, :vaccinated, :neutered, :microchipped,
                     :status, :intake_date, :photo, :created_by)";

        $this->db->query($sql, $this->buildParams($data));
        return (int) $this->db->lastInsertId();
    }


    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE animals SET
                    name           = :name,
                    species_id     = :species_id,
                    breed          = :breed,
                    age_years      = :age_years,
                    age_months     = :age_months,
                    gender         = :gender,
                    size           = :size,
                    color          = :color,
                    description    = :description,
                    health_status  = :health_status,
                    vaccinated     = :vaccinated,
                    neutered       = :neutered,
                    microchipped   = :microchipped,
                    status         = :status,
                    intake_date    = :intake_date,
                    photo          = :photo
                WHERE id = :id";

        $params = $this->buildParams($data);
        unset($params[':created_by']);
        $params[':id'] = $id;

        $stmt = $this->db->query($sql, $params);
        return $stmt->rowCount() > 0;
    }


    public function delete(int $id): bool
    {
        $stmt = $this->db->query('DELETE FROM animals WHERE id = :id', [':id' => $id]);
        return $stmt->rowCount() > 0;
    }


    private function buildParams(array $data): array
    {
        return [
            ':name'          => $data['name'],
            ':species_id'    => (int)   $data['species_id'],
            ':breed'         => $data['breed']        ?? null,
            ':age_years'     => (int)   ($data['age_years']  ?? 0),
            ':age_months'    => (int)   ($data['age_months'] ?? 0),
            ':gender'        => $data['gender']       ?? 'unknown',
            ':size'          => $data['size']         ?? 'medium',
            ':color'         => $data['color']        ?? null,
            ':description'   => $data['description']  ?? null,
            ':health_status' => $data['health_status'] ?? 'healthy',
            ':vaccinated'    => (int) !empty($data['vaccinated']),
            ':neutered'      => (int) !empty($data['neutered']),
            ':microchipped'  => (int) !empty($data['microchipped']),
            ':status'        => $data['status']       ?? 'available',
            ':intake_date'   => $data['intake_date'],
            ':photo'         => $data['photo']        ?? null,
            ':created_by'    => $data['created_by']   ?? null,
        ];
    }
}