<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = getDBConnection();
    }
    
    public function emailExists($email) {
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }
    
    public function register($nombre, $email, $password) {
        // Validar contraseña
        if (strlen($password) < 6) {
            return "La contraseña debe tener al menos 6 caracteres";
        }
        
        // Verificar si el email ya existe
        if ($this->emailExists($email)) {
            return "El email ya está registrado";
        }
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        
        if ($stmt->execute([$nombre, $email, $hashedPassword])) {
            return true;
        } else {
            return "Error al registrar usuario";
        }
    }
    
    public function login($email, $password) {
        $sql = "SELECT * FROM usuarios WHERE email = ? AND activo = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}
?>