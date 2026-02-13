<?php
/**
 * Contrôleur Services (liste, détail, recherche)
 */

namespace Controllers;

use Core\Controller;
use Models\Service;
use Models\Category;
use Models\Review;

class ServiceController extends Controller
{
    public function index(): void
    {
        $serviceModel = new Service($this->db);
        $categoryModel = new Category($this->db);
        
        $filters = [
            'category_id' => (int) ($_GET['category'] ?? 0) ?: null,
            'min_price'   => !empty($_GET['min_price']) ? (float) $_GET['min_price'] : null,
            'max_price'   => !empty($_GET['max_price']) ? (float) $_GET['max_price'] : null,
            'search'      => trim($_GET['q'] ?? '') ?: null,
        ];
        $filters = array_filter($filters);
        
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 12;
        
        $services = $serviceModel->all($filters, $page, $perPage);
        $total = $serviceModel->count($filters);
        $totalPages = (int) ceil($total / $perPage);
        $categories = $categoryModel->all();
        
        $this->render('services/index', [
            'services'    => $services,
            'categories'  => $categories,
            'filters'     => $filters,
            'page'        => $page,
            'totalPages'  => $totalPages,
            'total'       => $total,
        ]);
    }

    public function show(string $id): void
    {
        $serviceModel = new Service($this->db);
        $reviewModel = new Review($this->db);
        
        $service = $serviceModel->find((int) $id);
        if (!$service || !$service['is_active']) {
            http_response_code(404);
            require __DIR__ . '/../views/errors/404.php';
            return;
        }
        
        $reviews = $reviewModel->getByService((int) $id);
        $avgRating = $reviewModel->getAverageRating((int) $id);
        
        $this->render('services/show', [
            'service'   => $service,
            'reviews'   => $reviews,
            'avgRating' => $avgRating,
        ]);
    }

    /**
     * Recherche AJAX
     */
    public function search(): void
    {
        $q = trim($_GET['q'] ?? '');
        if (strlen($q) < 2) {
            $this->jsonResponse(['services' => []]);
            return;
        }
        
        $serviceModel = new Service($this->db);
        $services = $serviceModel->all(['search' => $q], 1, 10);
        
        $this->jsonResponse([
            'services' => array_map(function ($s) {
                return [
                    'id' => $s['id'],
                    'title' => $s['title'],
                    'price' => $s['price'],
                    'url' => baseUrl('/service/' . $s['id']),
                ];
            }, $services),
        ]);
    }
}
