<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Trámites Universitarios - UMSA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/sistema-tramites-universitarios/public/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-umsa">
        <div class="container">
            <a class="navbar-brand" href="?page=tramites">
                <i class="bi bi-building"></i> UMSA - Sistema de Trámites
            </a>
            <?php if (isset($_SESSION['user'])): ?>
            <div class="navbar-nav ms-auto">
                <!-- Enlace al Dashboard -->
                <a class="nav-link" href="?page=dashboard">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                
                <!-- Notificaciones -->
                <?php
                $numNotificaciones = 0;
                $notificacionesRecientes = [];
                
                // Cargar notificaciones solo si el archivo existe
                $notificacionPath = __DIR__ . '/../models/Notificacion.php';
                if (file_exists($notificacionPath)) {
                    require_once $notificacionPath;
                    try {
                        $notificacionModel = new Notificacion();
                        $numNotificaciones = $notificacionModel->obtenerNoLeidas($_SESSION['user']['id']);
                        $notificacionesRecientes = $notificacionModel->obtenerRecientes($_SESSION['user']['id'], 5);
                    } catch (Exception $e) {
                        // Silenciar errores para no romper el layout
                        error_log("Error cargando notificaciones: " . $e->getMessage());
                    }
                }
                ?>
                <div class="nav-item dropdown">
                    <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-bell"></i>
                        <?php if ($numNotificaciones > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo $numNotificaciones; ?>
                        </span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px;">
                        <li><h6 class="dropdown-header">Notificaciones Recientes</h6></li>
                        <?php if (empty($notificacionesRecientes)): ?>
                            <li><a class="dropdown-item text-muted" href="#"><small>No hay notificaciones</small></a></li>
                        <?php else: ?>
                            <?php foreach ($notificacionesRecientes as $notif): ?>
                            <li>
                                <a class="dropdown-item <?php echo !$notif['leida'] ? 'fw-bold' : ''; ?>" href="#">
                                    <div class="d-flex w-100 justify-content-between">
                                        <small><?php echo htmlspecialchars($notif['titulo']); ?></small>
                                        <small class="text-muted"><?php echo date('H:i', strtotime($notif['fecha_creacion'])); ?></small>
                                    </div>
                                    <small class="text-muted"><?php echo htmlspecialchars($notif['mensaje']); ?></small>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center small" href="#">Ver todas las notificaciones</a></li>
                    </ul>
                </div>

                <!-- Usuario actual -->
                <?php if ($_SESSION['user']['rol'] == 'admin'): ?>
                    <a class="nav-link" href="?page=reportes">
                        <i class="bi bi-graph-up"></i> Reportes
                    </a>
                <?php endif; ?>
                
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> Hola, <?php echo $_SESSION['user']['nombre']; ?>
                </span>
                <a class="nav-link" href="?page=logout">
                    <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                </a>
            </div>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container mt-4 fade-in">