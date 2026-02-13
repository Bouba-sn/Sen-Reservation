<?php
/**
 * Modèle Payment
 */

namespace Models;

use PDO;

class Payment
{
    public function __construct(
        private PDO $db
    ) {}

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO payments (booking_id, amount, status, payment_method)
            VALUES (?, ?, 'en_attente', ?)
        ");
        $stmt->execute([
            $data['booking_id'],
            $data['amount'],
            $data['payment_method'] ?? 'especes',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $allowed = ['en_attente', 'paye', 'rembourse', 'echoue'];
        if (!in_array($status, $allowed)) return false;
        $stmt = $this->db->prepare("UPDATE payments SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function getByBooking(int $bookingId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM payments WHERE booking_id = ?");
        $stmt->execute([$bookingId]);
        $payment = $stmt->fetch();
        return $payment ?: null;
    }

    public function getTotalRevenue(): float
    {
        $stmt = $this->db->query("SELECT SUM(amount) FROM payments WHERE status = 'paye'");
        return (float) ($stmt->fetchColumn() ?? 0);
    }
}
