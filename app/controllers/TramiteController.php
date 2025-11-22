<?php
require_once __DIR__ . '/../models/Tramite.php';

class TramiteController {
    private $tramiteModel;
    
    public function __construct() {
        $this->tramiteModel = new Tramite();
    }
    
    public function crearTramite($tipo, $descripcion, $usuario_id) {
        $result = $this->tramiteModel->crear($tipo, $descripcion, $usuario_id);
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'Trámite creado exitosamente',
                'tramite_id' => $this->tramiteModel->getLastInsertId()
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al crear el trámite'
            ];
        }
    }
    
    public function listarTramitesUsuario($usuario_id, $pagina = 1, $porPagina = 10) {
        $tramites = $this->tramiteModel->listarConPaginacion($usuario_id, $pagina, $porPagina);
        $total = $this->tramiteModel->contarTramites($usuario_id);
        
        return [
            'success' => true,
            'data' => $tramites,
            'paginacion' => [
                'pagina_actual' => $pagina,
                'total_paginas' => ceil($total / $porPagina),
                'total_tramites' => $total,
                'por_pagina' => $porPagina
            ]
        ];
    }
    
    public function listarTodosTramites($pagina = 1, $porPagina = 10) {
        // Solo para administradores
        if ($_SESSION['user']['rol'] != 'admin') {
            return [
                'success' => false,
                'message' => 'No tienes permisos para ver todos los trámites'
            ];
        }
        
        $tramites = $this->tramiteModel->listarConPaginacion(null, $pagina, $porPagina);
        $total = $this->tramiteModel->contarTramites();
        
        return [
            'success' => true,
            'data' => $tramites,
            'paginacion' => [
                'pagina_actual' => $pagina,
                'total_paginas' => ceil($total / $porPagina),
                'total_tramites' => $total,
                'por_pagina' => $porPagina
            ]
        ];
    }
    
    public function cambiarEstadoTramite($tramite_id, $nuevo_estado) {
        // Solo para administradores
        if ($_SESSION['user']['rol'] != 'admin') {
            return [
                'success' => false,
                'message' => 'No tienes permisos para cambiar estados de trámites'
            ];
        }
        
        $estados_permitidos = ['pendiente', 'aprobado', 'rechazado'];
        if (!in_array($nuevo_estado, $estados_permitidos)) {
            return [
                'success' => false,
                'message' => 'Estado no válido'
            ];
        }
        
        $result = $this->tramiteModel->actualizarEstado($tramite_id, $nuevo_estado);
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'Estado del trámite actualizado correctamente'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al actualizar el estado del trámite'
            ];
        }
    }
    
    public function obtenerTramite($tramite_id) {
        $tramite = $this->tramiteModel->obtenerPorId($tramite_id);
        
        if ($tramite) {
            // Verificar que el usuario tenga permisos para ver este trámite
            if ($_SESSION['user']['rol'] != 'admin' && $tramite['usuario_id'] != $_SESSION['user']['id']) {
                return [
                    'success' => false,
                    'message' => 'No tienes permisos para ver este trámite'
                ];
            }
            
            return [
                'success' => true,
                'data' => $tramite
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Trámite no encontrado'
            ];
        }
    }
    
    public function getEstadisticasGenerales() {
        // Solo para administradores
        if ($_SESSION['user']['rol'] != 'admin') {
            return [
                'success' => false,
                'message' => 'No tienes permisos para ver estadísticas'
            ];
        }
        
        $sql = "SELECT 
                estado,
                COUNT(*) as total,
                (COUNT(*) * 100.0 / (SELECT COUNT(*) FROM tramites)) as porcentaje
                FROM tramites 
                GROUP BY estado";
        
        $estadisticas = $this->tramiteModel->ejecutarConsulta($sql);
        
        return [
            'success' => true,
            'data' => $estadisticas
        ];
    }
}
?>