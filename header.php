<?php
/**
 * models/Category.php — PHP 8.0+
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    public function getAll(): array
    {
        return $this->db->query(
            'SELECT id, name FROM categories ORDER BY name ASC'
        )->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT id, name FROM categories WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $name): int|false
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO categories (name) VALUES (:name)'
            );
            $stmt->execute([':name' => $name]);
            return (int) $this->db->lastInsertId();
        } catch (PDOException) {
            return false; // duplicate
        }
    }

    public function update(int $id, string $name): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE categories SET name = :name WHERE id = :id'
        );
        return $stmt->execute([':name' => $name, ':id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
