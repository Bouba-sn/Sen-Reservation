<?php
/**
 * Contrôleur Admin
 */

namespace Controllers;

use Core\Controller;
use Core\Middleware;
use Models\User;
use Models\Service;
use Models\Category;
use Models\Booking;

class AdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Middleware::admin();
    }

    public function index(): void
    {
        $userModel = new User($this->db);
        $serviceModel = new Service($this->db);
        $bookingModel = new Booking($this->db);
        
        $stats = [
            'users'    => $userModel->count(),
            'services' => $serviceModel->count([], false),
            'bookings' => $bookingModel->count(),
            'bookings_by_status' => $bookingModel->getStats(),
        ];
        
        $stmt = $this->db->query("
            SELECT b.*, s.title as service_title, u.name as client_name
            FROM bookings b
            JOIN services s ON b.service_id = s.id
            JOIN users u ON b.client_id = u.id
            ORDER BY b.created_at DESC LIMIT 10
        ");
        $recentBookings = $stmt->fetchAll();
        
        $this->render('admin/dashboard', [
            'stats'           => $stats,
            'recentBookings'  => $recentBookings,
        ]);
    }

    public function users(): void
    {
        $userModel = new User($this->db);
        $users = $userModel->all();
        
        $this->render('admin/users', ['users' => $users]);
    }

    public function deleteUser(string $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrf($_POST['csrf_token'] ?? '')) {
            $this->setFlash('danger', 'Action non autorisée.');
            $this->redirect(baseUrl('/admin/users'));
            return;
        }
        
        if ((int) $id === $_SESSION['user_id']) {
            $this->setFlash('danger', 'Vous ne pouvez pas supprimer votre propre compte.');
            $this->redirect(baseUrl('/admin/users'));
            return;
        }
        
        $userModel = new User($this->db);
        $userModel->delete((int) $id);
        $this->setFlash('success', 'Utilisateur supprimé.');
        $this->redirect(baseUrl('/admin/users'));
    }

    public function categories(): void
    {
        $categoryModel = new Category($this->db);
        $categories = $categoryModel->all();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrf($_POST['csrf_token'] ?? '')) {
                $this->setFlash('danger', 'Token invalide.');
                $this->redirect(baseUrl('/admin/categories'));
                return;
            }
            
            if (!empty($_POST['name'])) {
                $categoryModel->create([
                    'name' => trim($_POST['name']),
                    'description' => trim($_POST['description'] ?? ''),
                ]);
                $this->setFlash('success', 'Catégorie créée.');
            }
            $this->redirect(baseUrl('/admin/categories'));
            return;
        }
        
        $this->render('admin/categories', ['categories' => $categories]);
    }

    public function editCategory(string $id): void
    {
        $categoryModel = new Category($this->db);
        $category = $categoryModel->find((int) $id);
        
        if (!$category) {
            $this->setFlash('danger', 'Catégorie non trouvée.');
            $this->redirect(baseUrl('/admin/categories'));
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrf($_POST['csrf_token'] ?? '')) {
                $this->setFlash('danger', 'Token invalide.');
                $this->redirect(baseUrl('/admin/categories'));
                return;
            }
            
            $categoryModel->update((int) $id, [
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description'] ?? ''),
            ]);
            $this->setFlash('success', 'Catégorie modifiée.');
            $this->redirect(baseUrl('/admin/categories'));
            return;
        }
        
        $this->render('admin/category-form', ['category' => $category]);
    }

    public function deleteCategory(string $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrf($_POST['csrf_token'] ?? '')) {
            $this->setFlash('danger', 'Action non autorisée.');
            $this->redirect(baseUrl('/admin/categories'));
            return;
        }
        
        $categoryModel = new Category($this->db);
        $categoryModel->delete((int) $id);
        $this->setFlash('success', 'Catégorie supprimée.');
        $this->redirect(baseUrl('/admin/categories'));
    }

    public function services(): void
    {
        $stmt = $this->db->query("
            SELECT s.*, c.name as category_name, u.name as provider_name
            FROM services s
            LEFT JOIN categories c ON s.category_id = c.id
            LEFT JOIN users u ON s.user_id = u.id
            ORDER BY s.created_at DESC
        ");
        $services = $stmt->fetchAll();
        
        $this->render('admin/services', ['services' => $services]);
    }

    public function deleteService(string $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrf($_POST['csrf_token'] ?? '')) {
            $this->setFlash('danger', 'Action non autorisée.');
            $this->redirect(baseUrl('/admin/services'));
            return;
        }
        
        $serviceModel = new Service($this->db);
        $serviceModel->delete((int) $id);
        $this->setFlash('success', 'Service supprimé.');
        $this->redirect(baseUrl('/admin/services'));
    }
}
