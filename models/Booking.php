<?php
/**
 * Modèle Booking
 */

namespace Models;

use PDO;

class Booking
{
    public function __construct(
        private PDO $db
    ) {}

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT b.*, s.title as service_title, s.price, s.user_id as provider_id,
                   u.name as client_name, u.email as client_email
            FROM bookings b
            JOIN services s ON b.service_id = s.id
            JOIN users u ON b.client_id = u.id
            WHERE b.id = ?
        ");
        $stmt->execute([$id]);
        $booking = $stmt->fetch();
        return $booking ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO bookings (service_id, client_id, date, time, status, notes)
            VALUES (?, ?, ?, ?, 'en_attente', ?)
        ");
        $stmt->execute([
            $data['service_id'],
            $data['client_id'],
            $data['date'],
            $data['time'],
            $data['notes'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $allowed = ['en_attente', 'accepte', 'refuse', 'termine', 'annule'];
        if (!in_array($status, $allowed)) return false;
        
        $stmt = $this->db->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function getByClient(int $clientId): array
    {
        $stmt = $this->db->prepare("
            SELECT b.*, s.title as service_title, s.price, s.image,
                   u.name as provider_name
            FROM bookings b
            JOIN services s ON b.service_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE b.client_id = ?
            ORDER BY b.date DESC, b.time DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public function getByProvider(int $providerId): array
    {
        $stmt = $this->db->prepare("
            SELECT b.*, s.title as service_title, s.price,
                   u.name as client_name, u.email as client_email, u.phone as client_phone
            FROM bookings b
            JOIN services s ON b.service_id = s.id
            JOIN users u ON b.client_id = u.id
            WHERE s.user_id = ?
            ORDER BY b.date DESC, b.time DESC
        ");
        $stmt->execute([$providerId]);
        return $stmt->fetchAll();
    }

    public function getCompletedByClient(int $clientId): array
    {
        $stmt = $this->db->prepare("
            SELECT b.*, s.title as service_title
            FROM bookings b
            JOIN services s ON b.service_id = s.id
            WHERE b.client_id = ? AND b.status = 'termine'
            AND NOT EXISTS (SELECT 1 FROM reviews r WHERE r.booking_id = b.id)
            ORDER BY b.date DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }

    public function count(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM bookings");
        return (int) $stmt->fetchColumn();
    }

    public function getStats(): array
    {
        $stmt = $this->db->query("
            SELECT status, COUNT(*) as count FROM bookings GROUP BY status
        ");
        $rows = $stmt->fetchAll();
        $stats = ['en_attente' => 0, 'accepte' => 0, 'refuse' => 0, 'termine' => 0, 'annule' => 0];
        foreach ($rows as $row) {
            $stats[$row['status']] = (int) $row['count'];
        }
        return $stats;
    }

    public function isSlotAvailable(int $serviceId, string $date, string $time): bool
    {
        $stmt = $this->db->prepare("
            SELECT id FROM bookings
            WHERE service_id = ? AND date = ? AND time = ?
            AND status IN ('en_attente', 'accepte')
        ");
        $stmt->execute([$serviceId, $date, $time]);
        return !$stmt->fetch();
    }
}
