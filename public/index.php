<?php
/**
 * Punto de entrada público del sistema
 * 
 * Este archivo maneja todas las rutas y controladores del sistema
 * Implementa el patrón Front Controller
 */

// Configuración de seguridad
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');

// Mostrar errores solo en desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Cargar archivos necesarios
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Tramite.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../app/controllers/TramiteController.php';
require_once __DIR__ . '/../app/controllers/ReporteController.php';

// Inicializar controladores
$authController = new AuthController();
$userController = new UserController();
$tramiteController = new TramiteController();
$reporteController = new ReporteController();

// Obtener página solicitada
$page = $_GET['page'] ?? 'login';
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Procesar solicitudes
try {
    switch ($page) {
        case 'login':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
                $user = $authController->login($_POST['email'], $_POST['password']);
                if ($user) {
                    $_SESSION['user'] = $user;
                    header("Location: ?page=tramites");
                    exit();
                } else {
                    $error = "Credenciales incorrectas";
                }
            }
            include __DIR__ . '/../app/views/auth/login.php';
            break;

        case 'register':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
                $result = $authController->register($_POST['nombre'], $_POST['email'], $_POST['password']);
                if ($result === true) {
                    header("Location: ?page=login&success=1");
                    exit();
                } else {
                    $error = $result;
                }
            }
            include __DIR__ . '/../app/views/auth/register.php';
            break;

        case 'dashboard':
            $authController->requireAuth();
            include __DIR__ . '/../app/views/dashboard.php';
            break;

        case 'tramites':
            $authController->requireAuth();
            $pagina = $_GET['pagina'] ?? 1;
            $porPagina = 10;
            
            if ($_SESSION['user']['rol'] == 'admin') {
                $result = $tramiteController->listarTodosTramites($pagina, $porPagina);
            } else {
                $result = $tramiteController->listarTramitesUsuario($_SESSION['user']['id'], $pagina, $porPagina);
            }
            
            $tramites = $result['data'] ?? [];
            $paginacion = $result['paginacion'] ?? [];
            include __DIR__ . '/../app/views/tramites/list.php';
            break;

        case 'create_tramite':
            $authController->requireAuth();
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tipo'])) {
                $result = $tramiteController->crearTramite(
                    $_POST['tipo'], 
                    $_POST['descripcion'], 
                    $_SESSION['user']['id']
                );
                if ($result['success']) {
                    header("Location: ?page=tramites&success=1");
                    exit();
                } else {
                    $error = $result['message'];
                }
            }
            include __DIR__ . '/../app/views/tramites/create.php';
            break;

        case 'reportes':
            $authController->requireAdmin();
            $reportes = $reporteController->generarReporte($_GET);
            $estadisticas = $reporteController->getEstadisticas();
            include __DIR__ . '/../app/views/reportes/index.php';
            break;

        case 'logout':
            $authController->logout();
            header("Location: ?page=login");
            exit();
            break;

        // Acciones AJAX/API
        case 'api':
            $authController->requireAuth();
            $api_action = $_GET['action'] ?? '';
            header('Content-Type: application/json');
            
            switch ($api_action) {
                case 'aprobar_tramite':
                    if ($_SESSION['user']['rol'] == 'admin') {
                        $result = $tramiteController->cambiarEstadoTramite($_GET['id'], 'aprobado');
                        echo json_encode($result);
                    }
                    break;
                    
                case 'rechazar_tramite':
                    if ($_SESSION['user']['rol'] == 'admin') {
                        $result = $tramiteController->cambiarEstadoTramite($_GET['id'], 'rechazado');
                        echo json_encode($result);
                    }
                    break;
                    
                default:
                    echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            }
            exit();
            break;

        default:
            include __DIR__ . '/../app/views/auth/login.php';
            break;
    }
    
} catch (Exception $e) {
    // Manejo de errores
    error_log("Error en la aplicación: " . $e->getMessage());
    
    // Mostrar página de error amigable
    if (!headers_sent()) {
        header("HTTP/1.1 500 Internal Server Error");
    }
    
    // Verificar si existe la vista de error, sino mostrar error básico
    $errorViewPath = __DIR__ . '/../app/views/errors/500.php';
    if (file_exists($errorViewPath)) {
        include $errorViewPath;
    } else {
        echo "<h1>Error del Sistema</h1>";
        echo "<p>Ha ocurrido un error inesperado. Por favor, intenta nuevamente.</p>";
        if (ini_get('display_errors')) {
            echo "<pre>" . $e->getMessage() . "</pre>";
        }
    }
}
?>