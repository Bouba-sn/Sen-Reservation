<?php
/**
 * Contrôleur Réservations (client)
 */

namespace Controllers;

use Core\Controller;
use Core\Middleware;
use Models\Service;
use Models\Booking;

class BookingController extends Controller
{
    public function create(string $serviceId): void
    {
        Middleware::auth();
        Middleware::client();
        
        $serviceModel = new Service($this->db);
        $service = $serviceModel->find((int) $serviceId);
        
        if (!$service || !$service['is_active']) {
            $this->setFlash('danger', 'Service non trouvé.');
            $this->redirect(baseUrl('/services'));
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrf($_POST['csrf_token'] ?? '')) {
                $this->setFlash('danger', 'Token invalide.');
                $this->redirect(baseUrl('/service/' . $serviceId));
                return;
            }
            
            $date = $_POST['date'] ?? '';
            $time = $_POST['time'] ?? '';
            $notes = trim($_POST['notes'] ?? '');
            
            $errors = [];
            $dateObj = \DateTime::createFromFormat('Y-m-d', $date);
            if (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
                $errors[] = "Date invalide.";
            } elseif ($dateObj < new \DateTime('today')) {
                $errors[] = "La date ne peut pas être dans le passé.";
            }
            if (!preg_match('/^\d{2}:\d{2}$/', $time)) $errors[] = "Heure invalide (format HH:MM).";
            
            $bookingModel = new Booking($this->db);
            if (empty($errors) && !$bookingModel->isSlotAvailable((int) $serviceId, $date, $time . ':00')) {
                $errors[] = "Ce créneau n'est plus disponible.";
            }
            
            if (empty($errors)) {
                $bookingModel->create([
                    'service_id' => (int) $serviceId,
                    'client_id'  => $_SESSION['user_id'],
                    'date'       => $date,
                    'time'       => $time . ':00',
                    'notes'      => $notes ?: null,
                ]);
                
                $this->setFlash('success', 'Réservation envoyée avec succès.');
                $this->redirect(baseUrl('/dashboard'));
                return;
            }
            
            $this->render('bookings/create', [
                'service' => $service,
                'errors'  => $errors,
                'old'     => $_POST,
            ]);
            return;
        }
        
        $this->render('bookings/create', ['service' => $service]);
    }

}
