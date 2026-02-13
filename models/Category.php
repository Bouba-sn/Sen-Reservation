<?php
/**
 * Modèle Category
 */

namespace Models;

use PDO;

class Category
{
    public function __construct(
        private PDO $db
    ) {}

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $cat = $stmt->fetch();
        return $cat ?: null;
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE slug = ?");
        $stmt->execute([$slug]);
        $cat = $stmt->fetch();
        return $cat ?: null;
    }

    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $slug = $this->generateSlug($data['name']);
        $stmt = $this->db->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $slug,
            $data['description'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $slug = isset($data['name']) ? $this->generateSlug($data['name']) : null;
        $stmt = $this->db->prepare("SELECT name FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetch();
        if (!$current) return false;
        
        $name = $data['name'] ?? $current['name'];
        $slug = $slug ?? $this->generateSlug($name);
        
        $stmt = $this->db->prepare("UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?");
        return $stmt->execute([
            $name,
            $slug,
            $data['description'] ?? null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }

    private function generateSlug(string $name): string
    {
        $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($name));
        return trim($slug, '-');
    }
}
