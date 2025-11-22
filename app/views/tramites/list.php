<?php
if (!isset($tramites)) {
    die("Error: No se pudieron cargar los trámites");
}
?>

<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- Mensajes -->
<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle"></i> Trámite creado exitosamente!
    </div>
<?php endif; ?>

<?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Estado del trámite actualizado!
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <h3><i class="bi bi-folder"></i> Mis Trámites</h3>
        
        <!-- NUEVO: Barra de búsqueda -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="">
                    <input type="hidden" name="page" value="tramites">
                    <div class="row">
                        <div class="col-md-8">
                            <input type="text" class="form-control" name="busqueda" 
                                   placeholder="Buscar por tipo o descripción..." 
                                   value="<?php echo $_GET['busqueda'] ?? ''; ?>">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Buscar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="mb-3">
            <a href="?page=create_tramite" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Trámite
            </a>
            <?php if ($_SESSION['user']['rol'] == 'admin'): ?>
                <a href="?page=reportes" class="btn btn-info">
                    <i class="bi bi-graph-up"></i> Reportes
                </a>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-body">
                <?php if (empty($tramites)): ?>
                    <p class="text-muted text-center py-4">
                        <i class="bi bi-inbox display-4 d-block mb-2"></i>
                        No hay trámites registrados.
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Descripción</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <?php if ($_SESSION['user']['rol'] == 'admin'): ?>
                                        <th>Usuario</th>
                                        <th>Acciones</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tramites as $tramite): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($tramite['tipo']); ?></td>
                                    <td>
                                        <small><?php echo htmlspecialchars($tramite['descripcion']); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge 
                                            <?php echo $tramite['estado'] == 'aprobado' ? 'bg-success' : 
                                                  ($tramite['estado'] == 'rechazado' ? 'bg-danger' : 'bg-warning'); ?>">
                                            <?php echo ucfirst($tramite['estado']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small><?php echo date('d/m/Y H:i', strtotime($tramite['fecha_creacion'])); ?></small>
                                    </td>
                                    <?php if ($_SESSION['user']['rol'] == 'admin'): ?>
                                        <td><?php echo htmlspecialchars($tramite['usuario_nombre'] ?? 'N/A'); ?></td>
                                        <td>
                                            <?php if ($tramite['estado'] == 'pendiente'): ?>
                                                <a href="?action=aprobar&id=<?php echo $tramite['id']; ?>" class="btn btn-sm btn-success">
                                                    <i class="bi bi-check-lg"></i> Aprobar
                                                </a>
                                                <a href="?action=rechazar&id=<?php echo $tramite['id']; ?>" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-x-lg"></i> Rechazar
                                                </a>
                                            <?php else: ?>
                                                <small class="text-muted">Finalizado</small>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-person-badge"></i> Información del Usuario</h5>
            </div>
            <div class="card-body">
                <p><strong>Nombre:</strong> <?php echo $_SESSION['user']['nombre']; ?></p>
                <p><strong>Email:</strong> <?php echo $_SESSION['user']['email']; ?></p>
                <p><strong>Rol:</strong> <?php echo ucfirst($_SESSION['user']['rol']); ?></p>
                <p><strong>Total Trámites:</strong> <?php echo $totalTramites ?? 0; ?></p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>