<?php
/**
 * Modèle Service
 */

namespace Models;

use PDO;

class Service
{
    public function __construct(
        private PDO $db
    ) {}

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT s.*, c.name as category_name, u.name as provider_name, u.email as provider_email
            FROM services s
            LEFT JOIN categories c ON s.category_id = c.id
            LEFT JOIN users u ON s.user_id = u.id
            WHERE s.id = ?
        ");
        $stmt->execute([$id]);
        $service = $stmt->fetch();
        return $service ?: null;
    }

    public function all(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        $where = ["s.is_active = 1"];
        $params = [];
        
        if (!empty($filters['category_id'])) {
            $where[] = "s.category_id = ?";
            $params[] = $filters['category_id'];
        }
        if (!empty($filters['min_price'])) {
            $where[] = "s.price >= ?";
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = "s.price <= ?";
            $params[] = $filters['max_price'];
        }
        if (!empty($filters['search'])) {
            $where[] = "(s.title LIKE ? OR s.description LIKE ?)";
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
        }
        
        $whereClause = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;
        
        $sql = "
            SELECT s.*, c.name as category_name, u.name as provider_name
            FROM services s
            LEFT JOIN categories c ON s.category_id = c.id
            LEFT JOIN users u ON s.user_id = u.id
            WHERE {$whereClause}
            ORDER BY s.created_at DESC
            LIMIT {$perPage} OFFSET {$offset}
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function count(array $filters = [], bool $activeOnly = true): int
    {
        $where = $activeOnly ? ["s.is_active = 1"] : ["1=1"];
        $params = [];
        
        if (!empty($filters['category_id'])) {
            $where[] = "s.category_id = ?";
            $params[] = $filters['category_id'];
        }
        if (!empty($filters['min_price'])) {
            $where[] = "s.price >= ?";
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = "s.price <= ?";
            $params[] = $filters['max_price'];
        }
        if (!empty($filters['search'])) {
            $where[] = "(s.title LIKE ? OR s.description LIKE ?)";
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
        }
        
        $whereClause = implode(' AND ', $where);
        $sql = "SELECT COUNT(*) FROM services s WHERE {$whereClause}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $slug = $this->generateSlug($data['title'], $data['user_id']);
        $stmt = $this->db->prepare("
            INSERT INTO services (user_id, category_id, title, slug, description, price, duration, image)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['user_id'],
            $data['category_id'],
            $data['title'],
            $slug,
            $data['description'],
            $data['price'],
            $data['duration'] ?? 60,
            $data['image'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $allowed = ['title', 'category_id', 'description', 'price', 'duration', 'image', 'is_active'];
        $fields = [];
        $params = [];
        
        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "{$field} = ?";
                $params[] = $data[$field];
            }
        }
        
        if (isset($data['title'])) {
            $stmt = $this->db->prepare("SELECT user_id FROM services WHERE id = ?");
            $stmt->execute([$id]);
            $service = $stmt->fetch();
            if ($service) {
                $fields[] = "slug = ?";
                $params[] = $this->generateSlug($data['title'], $service['user_id'], $id);
            }
        }
        
        if (empty($fields)) return false;
        
        $params[] = $id;
        $sql = "UPDATE services SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM services WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getByProvider(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT s.*, c.name as category_name
            FROM services s
            LEFT JOIN categories c ON s.category_id = c.id
            WHERE s.user_id = ?
            ORDER BY s.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    private function generateSlug(string $title, int $userId, ?int $excludeId = null): string
    {
        $base = preg_replace('/[^a-z0-9]+/i', '-', strtolower($title));
        $slug = trim($base, '-');
        $suffix = 0;
        
        while (true) {
            $check = $slug . ($suffix ? "-{$suffix}" : '');
            $sql = "SELECT id FROM services WHERE user_id = ? AND slug = ?";
            $params = [$userId, $check];
            if ($excludeId) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            if (!$stmt->fetch()) return $check;
            $suffix++;
        }
    }
}
