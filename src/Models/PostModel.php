<?php

declare(strict_types=1);

namespace App\Models;


class PostModel extends BaseModel
{
    public function findPublished(int $limit = 10, int $offset = 0): array
    {
        $stmt = $this->db->getPdo()->prepare(
            "SELECT p.*, u.username AS author_name
             FROM posts p
             LEFT JOIN users u ON u.id = p.author_id
             WHERE p.published = 1
             ORDER BY p.created_at DESC
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit',  $limit,  \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findAll(): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, u.username AS author_name
             FROM posts p
             LEFT JOIN users u ON u.id = p.author_id
             ORDER BY p.created_at DESC"
        );
    }

    public function findById(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT p.*, u.username AS author_name
             FROM posts p LEFT JOIN users u ON u.id = p.author_id
             WHERE p.id = :id LIMIT 1",
            [':id' => $id]
        );
    }

    public function findBySlug(string $slug): array|false
    {
        return $this->db->fetchOne(
            "SELECT p.*, u.username AS author_name
             FROM posts p LEFT JOIN users u ON u.id = p.author_id
             WHERE p.slug = :slug AND p.published = 1 LIMIT 1",
            [':slug' => $slug]
        );
    }

    public function create(array $data): int
    {
        $this->db->query(
            "INSERT INTO posts (title, slug, excerpt, content, author_id, published)
             VALUES (:title, :slug, :excerpt, :content, :author_id, :published)",
            [
                ':title'     => $data['title'],
                ':slug'      => $this->slugify($data['title']),
                ':excerpt'   => $data['excerpt']   ?? null,
                ':content'   => $data['content'],
                ':author_id' => $data['author_id'] ?? null,
                ':published' => (int) !empty($data['published']),
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->query(
            "UPDATE posts SET title = :title, slug = :slug, excerpt = :excerpt,
             content = :content, published = :published WHERE id = :id",
            [
                ':title'     => $data['title'],
                ':slug'      => $this->slugify($data['title']),
                ':excerpt'   => $data['excerpt'] ?? null,
                ':content'   => $data['content'],
                ':published' => (int) !empty($data['published']),
                ':id'        => $id,
            ]
        );
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->query('DELETE FROM posts WHERE id = :id', [':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    private function slugify(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        $map  = ['á'=>'a','ä'=>'a','č'=>'c','ď'=>'d','é'=>'e','í'=>'i','ĺ'=>'l','ľ'=>'l',
                 'ň'=>'n','ó'=>'o','ô'=>'o','ŕ'=>'r','š'=>'s','ť'=>'t','ú'=>'u','ý'=>'y','ž'=>'z'];
        $text = strtr($text, $map);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', trim($text));
        return $text;
    }
}
