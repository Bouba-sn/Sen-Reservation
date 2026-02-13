<?php
/**
 * Contrôleur Authentification
 */

namespace Controllers;

use Core\Controller;
use Core\Middleware;
use Models\User;

class AuthController extends Controller
{
    public function login(): void
    {
        Middleware::guest();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            $errors = [];
            if (empty($email)) $errors[] = "L'email est requis.";
            if (empty($password)) $errors[] = "Le mot de passe est requis.";
            
            if (empty($errors)) {
                $userModel = new User($this->db);
                $user = $userModel->findByEmail($email);
                
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    $redirect = $_SESSION['redirect_after_login'] ?? baseUrl('/dashboard');
                    unset($_SESSION['redirect_after_login']);
                    
                    $this->setFlash('success', 'Connexion réussie.');
                    $this->redirect($redirect);
                    return;
                }
                $errors[] = "Email ou mot de passe incorrect.";
            }
            
            $this->render('auth/login', ['errors' => $errors]);
            return;
        }
        
        $this->render('auth/login');
    }

    public function register(): void
    {
        Middleware::guest();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->validateCsrf($_POST['csrf_token'] ?? '')) {
                $this->setFlash('danger', 'Token de sécurité invalide.');
                $this->redirect(baseUrl('/auth/register'));
                return;
            }
            
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';
            
            $errors = [];
            if (strlen($name) < 2) $errors[] = "Le nom doit contenir au moins 2 caractères.";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";
            if (strlen($password) < 6) $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";
            if ($password !== $passwordConfirm) $errors[] = "Les mots de passe ne correspondent pas.";
            
            $userModel = new User($this->db);
            if ($userModel->findByEmail($email)) {
                $errors[] = "Cet email est déjà utilisé.";
            }
            
            if (empty($errors)) {
                $userModel->create([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'role' => 'client',
                ]);
                $this->setFlash('success', 'Inscription réussie. Connectez-vous.');
                $this->redirect(baseUrl('/auth/login'));
                return;
            }
            
            $this->render('auth/register', ['errors' => $errors, 'old' => $_POST, 'csrf_token' => $this->generateCsrfToken()]);
            return;
        }
        
        $this->render('auth/register', ['csrf_token' => $this->generateCsrfToken()]);
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect(baseUrl('/'));
    }
}
