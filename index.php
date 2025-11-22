<?php
/**
 * Sistema de Gestión de Trámites Universitarios - UMSA
 * 
 * Punto de entrada principal de la aplicación
 * Redirige automáticamente al directorio public/
 * 
 * @author [Tu nombre]
 * @version 1.0
 * @package SistemaTramites
 */

// Configuración básica de seguridad
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');

// Mostrar errores solo en desarrollo (quitar en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Iniciar sesión
session_start();

// Información del sistema
define('SISTEMA_NOMBRE', 'Sistema de Gestión de Trámites Universitarios');
define('SISTEMA_VERSION', '1.0');
define('SISTEMA_AUTOR', 'UMSA - Facultad de Ciencias Puras y Naturales');
define('SISTEMA_ANIO', '2024');

// Verificar si ya está logueado
if (isset($_SESSION['user'])) {
    // Si ya está autenticado, redirigir directamente a los trámites
    header("Location: public/?page=tramites");
    exit();
} else {
    // Si no está logueado, redirigir al login
    header("Location: public/?page=login");
    exit();
}

// Mensaje de fallback por si la redirección falla
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redireccionando - Sistema de Trámites UMSA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .loading-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #003366 0%, #8B0000 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .loading-spinner {
            width: 3rem;
            height: 3rem;
        }
    </style>
</head>
<body>
    <div class="loading-container">
        <div class="text-center">
            <div class="spinner-border loading-spinner mb-3" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <h4 class="mb-2">Sistema de Gestión de Trámites Universitarios</h4>
            <p class="mb-1">Universidad Mayor de San Andrés</p>
            <p class="mb-3">Facultad de Ciencias Puras y Naturales</p>
            <p>Redireccionando al sistema...</p>
            <div class="mt-3">
                <a href="public/?page=login" class="btn btn-light btn-sm">Ir al Login</a>
            </div>
        </div>
    </div>

    <script>
        // Redirección automática con JavaScript como respaldo
        setTimeout(function() {
            window.location.href = 'public/?page=login';
        }, 3000);
    </script>
</body>
</html>