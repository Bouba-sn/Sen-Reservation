<?php
/**
 * Contrôleur Accueil
 */

namespace Controllers;

use Core\Controller;
use Models\Service;
use Models\Category;

class HomeController extends Controller
{
    public function index(): void
    {
        $serviceModel = new Service($this->db);
        $categoryModel = new Category($this->db);
        
        $services = $serviceModel->all([], 1, 8);
        $categories = $categoryModel->all();
        
        $this->render('home/index', [
            'services'   => $services,
            'categories' => $categories,
        ]);
    }
}
