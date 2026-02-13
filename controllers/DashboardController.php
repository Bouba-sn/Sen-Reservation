<?php
/**
 * Contrôleur Dashboard
 */

namespace Controllers;

use Core\Controller;
use Core\Middleware;
use Models\Service;
use Models\Booking;

class DashboardController extends Controller
{
    public function index(): void
    {
        Middleware::auth();
        
        $userId = $_SESSION['user_id'];
        $role = $_SESSION['user_role'];
        
        if ($role === 'admin') {
            $this->redirect(baseUrl('/admin'));
            return;
        }
        
        $serviceModel = new Service($this->db);
        $bookingModel = new Booking($this->db);
        
        if ($role === 'prestataire') {
            $services = $serviceModel->getByProvider($userId);
            $bookings = $bookingModel->getByProvider($userId);
            $this->render('dashboard/provider', [
                'services' => $services,
                'bookings' => $bookings,
            ]);
        } else {
            $bookings = $bookingModel->getByClient($userId);
            $this->render('dashboard/client', ['bookings' => $bookings]);
        }
    }
}
