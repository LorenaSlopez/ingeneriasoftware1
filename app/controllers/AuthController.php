<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function login($email, $password) {
        return $this->userModel->login($email, $password);
    }
    
    public function register($nombre, $email, $password) {
        return $this->userModel->register($nombre, $email, $password);
    }
    
    public function logout() {
        session_destroy();
        return true;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user']);
    }
    
    public function getUserRole() {
        return $_SESSION['user']['rol'] ?? null;
    }
    
    public function getCurrentUser() {
        return $_SESSION['user'] ?? null;
    }
    
    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            header("Location: ?page=login");
            exit();
        }
    }
    
    public function requireAdmin() {
        $this->requireAuth();
        if ($this->getUserRole() != 'admin') {
            header("Location: ?page=tramites");
            exit();
        }
    }
}
?>