<?php
/**
 * Contrôleur Espace Prestataire
 */

namespace Controllers;

use Core\Controller;
use Core\Middleware;
use Models\Service;
use Models\Category;
use Models\Booking;

class ProviderController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Middleware::provider();
    }

    public function services(): void
    {
        $serviceModel = new Service($this->db);
        $services = $serviceModel->getByProvider($_SESSION['user_id']);
        
        $this->render('provider/services', ['services' => $services]);
    }

    public function create(): void
    {
        $categoryModel = new Category($this->db);
        $categories = $categoryModel->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrf($_POST['csrf_token'] ?? '')) {
                $this->setFlash('danger', 'Token invalide.');
                $this->redirect(baseUrl('/provider/services'));
                return;
            }
            
            $errors = $this->validateService($_POST);
            if (!empty($errors)) {
                $this->render('provider/service-form', [
                    'categories' => $categories,
                    'errors'     => $errors,
                    'old'        => $_POST,
                ]);
                return;
            }
            
            $imagePath = $this->handleImageUpload($_FILES['image'] ?? null);
            
            $serviceModel = new Service($this->db);
            $serviceModel->create([
                'user_id'     => $_SESSION['user_id'],
                'category_id' => (int) $_POST['category_id'],
                'title'       => trim($_POST['title']),
                'description' => trim($_POST['description']),
                'price'       => (float) $_POST['price'],
                'duration'    => (int) ($_POST['duration'] ?? 60),
                'image'       => $imagePath,
            ]);
            
            $this->setFlash('success', 'Service créé avec succès.');
            $this->redirect(baseUrl('/provider/services'));
            return;
        }
        
        $this->render('provider/service-form', ['categories' => $categories]);
    }

    public function edit(string $id): void
    {
        $serviceModel = new Service($this->db);
        $service = $serviceModel->find((int) $id);
        
        if (!$service || $service['user_id'] != $_SESSION['user_id'] && !isAdmin()) {
            $this->setFlash('danger', 'Service non trouvé.');
            $this->redirect(baseUrl('/provider/services'));
            return;
        }
        
        $categoryModel = new Category($this->db);
        $categories = $categoryModel->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrf($_POST['csrf_token'] ?? '')) {
                $this->setFlash('danger', 'Token invalide.');
                $this->redirect(baseUrl('/provider/services'));
                return;
            }
            
            $errors = $this->validateService($_POST);
            if (!empty($errors)) {
                $this->render('provider/service-form', [
                    'service'    => array_merge($service, $_POST),
                    'categories' => $categories,
                    'errors'     => $errors,
                ]);
                return;
            }
            
            $imagePath = $this->handleImageUpload($_FILES['image'] ?? null);
            $data = [
                'category_id' => (int) $_POST['category_id'],
                'title'       => trim($_POST['title']),
                'description' => trim($_POST['description']),
                'price'       => (float) $_POST['price'],
                'duration'    => (int) ($_POST['duration'] ?? 60),
            ];
            if ($imagePath) $data['image'] = $imagePath;
            
            $serviceModel->update((int) $id, $data);
            $this->setFlash('success', 'Service modifié.');
            $this->redirect(baseUrl('/provider/services'));
            return;
        }
        
        $this->render('provider/service-form', [
            'service'    => $service,
            'categories' => $categories,
        ]);
    }

    public function delete(string $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrf($_POST['csrf_token'] ?? '')) {
            $this->setFlash('danger', 'Action non autorisée.');
            $this->redirect(baseUrl('/provider/services'));
            return;
        }
        
        $serviceModel = new Service($this->db);
        $service = $serviceModel->find((int) $id);
        
        if (!$service || $service['user_id'] != $_SESSION['user_id'] && !isAdmin()) {
            $this->setFlash('danger', 'Service non trouvé.');
        } else {
            $serviceModel->delete((int) $id);
            $this->setFlash('success', 'Service supprimé.');
        }
        $this->redirect(baseUrl('/provider/services'));
    }

    public function bookings(): void
    {
        $bookingModel = new Booking($this->db);
        $bookings = $bookingModel->getByProvider($_SESSION['user_id']);
        
        $this->render('provider/bookings', ['bookings' => $bookings]);
    }

    public function acceptBooking(string $id): void
    {
        $this->updateBookingStatus((int) $id, 'accepte');
    }

    public function refuseBooking(string $id): void
    {
        $this->updateBookingStatus((int) $id, 'refuse');
    }

    public function completeBooking(string $id): void
    {
        $this->updateBookingStatus((int) $id, 'termine');
    }

    private function updateBookingStatus(int $id, string $status): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrf($_POST['csrf_token'] ?? '')) {
            $this->setFlash('danger', 'Action non autorisée.');
            $this->redirect(baseUrl('/provider/bookings'));
            return;
        }
        
        $bookingModel = new Booking($this->db);
        $booking = $bookingModel->find($id);
        
        if (!$booking || $booking['provider_id'] != $_SESSION['user_id']) {
            $this->setFlash('danger', 'Réservation non trouvée.');
        } else {
            $bookingModel->updateStatus($id, $status);
            $labels = ['accepte' => 'acceptée', 'refuse' => 'refusée', 'termine' => 'terminée'];
            $this->setFlash('success', 'Réservation ' . ($labels[$status] ?? $status) . '.');
        }
        $this->redirect(baseUrl('/provider/bookings'));
    }

    private function validateService(array $data): array
    {
        $errors = [];
        if (strlen(trim($data['title'] ?? '')) < 3) $errors[] = "Le titre doit contenir au moins 3 caractères.";
        if (strlen(trim($data['description'] ?? '')) < 10) $errors[] = "La description doit contenir au moins 10 caractères.";
        if (empty($data['category_id']) || (int) $data['category_id'] < 1) $errors[] = "Sélectionnez une catégorie.";
        if (!isset($data['price']) || (float) $data['price'] <= 0) $errors[] = "Le prix doit être supérieur à 0.";
        return $errors;
    }

    private function handleImageUpload(?array $file): ?string
    {
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) return null;
        
        $config = require __DIR__ . '/../config/app.php';
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $config['allowed_extensions'])) return null;
        if ($file['size'] > $config['upload_max_size']) return null;
        
        $uploadDir = $config['upload_path'] . 'services/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        
        $filename = uniqid() . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return 'services/' . $filename;
        }
        return null;
    }
}
