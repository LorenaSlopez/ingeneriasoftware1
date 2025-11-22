<?php
require_once __DIR__ . '/../models/Tramite.php';

class ReporteController {
    private $tramiteModel;
    
    public function __construct() {
        $this->tramiteModel = new Tramite();
    }
    
    public function generarReporte($filtros = []) {
        $fecha_inicio = $filtros['fecha_inicio'] ?? null;
        $fecha_fin = $filtros['fecha_fin'] ?? null;
        $estado = $filtros['estado'] ?? null;
        
        $sql = "SELECT t.*, u.nombre as usuario_nombre 
                FROM tramites t 
                JOIN usuarios u ON t.usuario_id = u.id 
                WHERE 1=1";
        
        $params = [];
        
        if ($fecha_inicio) {
            $sql .= " AND DATE(t.fecha_creacion) >= ?";
            $params[] = $fecha_inicio;
        }
        
        if ($fecha_fin) {
            $sql .= " AND DATE(t.fecha_creacion) <= ?";
            $params[] = $fecha_fin;
        }
        
        if ($estado) {
            $sql .= " AND t.estado = ?";
            $params[] = $estado;
        }
        
        $sql .= " ORDER BY t.fecha_creacion DESC";
        
        return $this->tramiteModel->ejecutarConsulta($sql, $params);
    }
    
    public function getEstadisticas() {
        $sql = "SELECT 
                estado,
                COUNT(*) as total,
                (COUNT(*) * 100.0 / (SELECT COUNT(*) FROM tramites)) as porcentaje
                FROM tramites 
                GROUP BY estado";
        
        return $this->tramiteModel->ejecutarConsulta($sql);
    }
}
?>