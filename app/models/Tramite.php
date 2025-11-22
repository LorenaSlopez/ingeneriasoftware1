<?php
require_once __DIR__ . '/../config/database.php';

class Tramite {
    private $db;
    
    public function __construct() {
        $this->db = getDBConnection();
    }
    
    public function crear($tipo, $descripcion, $usuario_id) {
        $sql = "INSERT INTO tramites (tipo, descripcion, usuario_id) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$tipo, $descripcion, $usuario_id]);
    }
    
    public function listarPorUsuario($usuario_id) {
        $sql = "SELECT * FROM tramites WHERE usuario_id = ? ORDER BY fecha_creacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function listarTodos() {
        $sql = "SELECT t.*, u.nombre as usuario_nombre 
                FROM tramites t 
                JOIN usuarios u ON t.usuario_id = u.id 
                ORDER BY t.fecha_creacion DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function actualizarEstado($id, $estado) {
        $sql = "UPDATE tramites SET estado = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$estado, $id]);
    }
    
    public function ejecutarConsulta($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarConPaginacion($usuario_id, $pagina = 1, $porPagina = 10) {
        $offset = ($pagina - 1) * $porPagina;
        
        if ($_SESSION['user']['rol'] == 'admin') {
            $sql = "SELECT t.*, u.nombre as usuario_nombre 
                    FROM tramites t 
                    JOIN usuarios u ON t.usuario_id = u.id 
                    ORDER BY t.fecha_creacion DESC 
                    LIMIT $porPagina OFFSET $offset";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        } else {
            $sql = "SELECT * FROM tramites 
                    WHERE usuario_id = ? 
                    ORDER BY fecha_creacion DESC 
                    LIMIT $porPagina OFFSET $offset";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$usuario_id]);
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarTramites($usuario_id = null) {
        if ($_SESSION['user']['rol'] == 'admin') {
            $sql = "SELECT COUNT(*) as total FROM tramites";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        } else {
            $sql = "SELECT COUNT(*) as total FROM tramites WHERE usuario_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$usuario_id]);
        }
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }
    public function obtenerPorId($id) {
    $sql = "SELECT t.*, u.nombre as usuario_nombre, u.email as usuario_email 
            FROM tramites t 
            JOIN usuarios u ON t.usuario_id = u.id 
            WHERE t.id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function getLastInsertId() {
    return $this->db->lastInsertId();
}

public function eliminarTramite($id) {
    // Solo permitir si el usuario es el dueño o admin
    if ($_SESSION['user']['rol'] != 'admin') {
        $sql = "DELETE FROM tramites WHERE id = ? AND usuario_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id, $_SESSION['user']['id']]);
    } else {
        $sql = "DELETE FROM tramites WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
}
?>