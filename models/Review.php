<?php
/**
 * Modèle Review
 */

namespace Models;

use PDO;

class Review
{
    public function __construct(
        private PDO $db
    ) {}

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO reviews (booking_id, rating, comment)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([
            $data['booking_id'],
            max(1, min(5, (int) $data['rating'])),
            $data['comment'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function getByService(int $serviceId): array
    {
        $stmt = $this->db->prepare("
            SELECT r.*, u.name as client_name
            FROM reviews r
            JOIN bookings b ON r.booking_id = b.id
            JOIN users u ON b.client_id = u.id
            WHERE b.service_id = ?
            ORDER BY r.created_at DESC
        ");
        $stmt->execute([$serviceId]);
        return $stmt->fetchAll();
    }

    public function getAverageRating(int $serviceId): float
    {
        $stmt = $this->db->prepare("
            SELECT AVG(r.rating) FROM reviews r
            JOIN bookings b ON r.booking_id = b.id
            WHERE b.service_id = ?
        ");
        $stmt->execute([$serviceId]);
        $avg = $stmt->fetchColumn();
        return round((float) $avg, 1);
    }

    public function existsForBooking(int $bookingId): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM reviews WHERE booking_id = ?");
        $stmt->execute([$bookingId]);
        return (bool) $stmt->fetch();
    }
}
