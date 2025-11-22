<?php
// Verificar que las variables existan, sino crear valores por defecto
if (!isset($estadisticas)) {
    $estadisticas = [
        'total_tramites' => 0,
        'pendientes' => 0,
        'aprobados' => 0,
        'rechazados' => 0
    ];
}

if (!isset($tramitesRecientes)) {
    $tramitesRecientes = [];
}

// Si no hay trámites recientes, intentar obtener algunos
if (empty($tramitesRecientes)) {
    require_once __DIR__ . '/../models/Tramite.php';
    $tramiteModel = new Tramite();
    
    if ($_SESSION['user']['rol'] == 'admin') {
        $tramitesRecientes = $tramiteModel->listarConPaginacion(null, 1, 5);
    } else {
        $tramitesRecientes = $tramiteModel->listarConPaginacion($_SESSION['user']['id'], 1, 5);
    }
}
?>

<?php include __DIR__ . '/layout/header.php'; ?>

<h3><i class="bi bi-speedometer2"></i> Dashboard</h3>

<!-- Tarjetas de estadísticas -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $estadisticas['total_tramites']; ?></h4>
                        <p class="mb-0">Total Trámites</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-folder display-6 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $estadisticas['pendientes']; ?></h4>
                        <p class="mb-0">Pendientes</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-clock display-6 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $estadisticas['aprobados']; ?></h4>
                        <p class="mb-0">Aprobados</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle display-6 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $estadisticas['rechazados']; ?></h4>
                        <p class="mb-0">Rechazados</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-x-circle display-6 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Acciones rápidas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-lightning"></i> Acciones Rápidas</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 d-md-flex">
                    <a href="?page=create_tramite" class="btn btn-primary me-2">
                        <i class="bi bi-plus-circle"></i> Nuevo Trámite
                    </a>
                    <a href="?page=tramites" class="btn btn-outline-primary me-2">
                        <i class="bi bi-list-ul"></i> Ver Todos los Trámites
                    </a>
                    <?php if ($_SESSION['user']['rol'] == 'admin'): ?>
                    <a href="?page=reportes" class="btn btn-outline-info">
                        <i class="bi bi-graph-up"></i> Ver Reportes
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Trámites recientes -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5><i class="bi bi-clock-history"></i> Trámites Recientes</h5>
        <a href="?page=tramites" class="btn btn-sm btn-outline-primary">Ver todos</a>
    </div>
    <div class="card-body">
        <?php if (empty($tramitesRecientes)): ?>
            <p class="text-muted text-center py-3">
                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                No hay trámites recientes
            </p>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($tramitesRecientes as $tramite): ?>
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <h6 class="mb-1"><?php echo htmlspecialchars($tramite['tipo']); ?></h6>
                            <p class="mb-1 text-muted"><?php echo htmlspecialchars($tramite['descripcion']); ?></p>
                            <small class="text-muted">
                                <?php echo date('d/m/Y H:i', strtotime($tramite['fecha_creacion'])); ?>
                                <?php if ($_SESSION['user']['rol'] == 'admin' && isset($tramite['usuario_nombre'])): ?>
                                    • Por: <?php echo htmlspecialchars($tramite['usuario_nombre']); ?>
                                <?php endif; ?>
                            </small>
                        </div>
                        <span class="badge bg-<?php echo $tramite['estado'] == 'aprobado' ? 'success' : ($tramite['estado'] == 'rechazado' ? 'danger' : 'warning'); ?> ms-2">
                            <?php echo ucfirst($tramite['estado']); ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>