<?php
require_once __DIR__ . '/../config/database.php';

class Notificacion {
    private $db;
    
    public function __construct() {
        $this->db = getDBConnection();
    }
    
    public function crear($usuario_id, $titulo, $mensaje, $tipo = 'info') {
        $sql = "INSERT INTO notificaciones (usuario_id, titulo, mensaje, tipo, leida, fecha_creacion) 
                VALUES (?, ?, ?, ?, 0, NOW())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$usuario_id, $titulo, $mensaje, $tipo]);
    }
    
    public function obtenerNoLeidas($usuario_id) {
        $sql = "SELECT COUNT(*) as total FROM notificaciones 
                WHERE usuario_id = ? AND leida = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuario_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
    
    public function obtenerRecientes($usuario_id, $limite = 5) {
        $sql = "SELECT * FROM notificaciones 
                WHERE usuario_id = ? 
                ORDER BY fecha_creacion DESC 
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$usuario_id, $limite]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function marcarComoLeida($notificacion_id, $usuario_id) {
        $sql = "UPDATE notificaciones SET leida = 1 
                WHERE id = ? AND usuario_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$notificacion_id, $usuario_id]);
    }
    
    public function notificarCambioEstado($tramite_id, $nuevo_estado) {
        // Obtener información del trámite
        $sql = "SELECT t.*, u.id as usuario_id, u.nombre as usuario_nombre 
                FROM tramites t 
                JOIN usuarios u ON t.usuario_id = u.id 
                WHERE t.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tramite_id]);
        $tramite = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($tramite) {
            $titulo = "Estado de trámite actualizado";
            $mensaje = "Tu trámite '{$tramite['tipo']}' ha sido {$nuevo_estado}";
            
            return $this->crear($tramite['usuario_id'], $titulo, $mensaje, $nuevo_estado);
        }
        return false;
    }
    
    public function notificarNuevoTramite($tramite_id) {
        // Notificar a administradores sobre nuevo trámite
        $sql = "SELECT u.id FROM usuarios u WHERE u.rol = 'admin' AND u.activo = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Obtener info del trámite
        $sql = "SELECT t.*, u.nombre as usuario_nombre 
                FROM tramites t 
                JOIN usuarios u ON t.usuario_id = u.id 
                WHERE t.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tramite_id]);
        $tramite = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $resultados = [];
        foreach ($admins as $admin) {
            $titulo = "Nuevo trámite solicitado";
            $mensaje = "El usuario {$tramite['usuario_nombre']} ha solicitado: {$tramite['tipo']}";
            $resultados[] = $this->crear($admin['id'], $titulo, $mensaje, 'info');
        }
        
        return $resultados;
    }
}
?>