<?php
if ($_SESSION['user']['rol'] != 'admin') {
    header("Location: ?page=tramites");
    exit();
}

require_once __DIR__ . '/../../controllers/ReporteController.php';
$reporteController = new ReporteController();
$reportes = $reporteController->generarReporte($_GET);
$estadisticas = $reporteController->getEstadisticas();
?>

<?php include __DIR__ . '/../layout/header.php'; ?>

<h3><i class="bi bi-graph-up"></i> Reportes de Trámites</h3>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-header">
        <h5><i class="bi bi-funnel"></i> Filtros</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="">
            <input type="hidden" name="page" value="reportes">
            <div class="row">
                <div class="col-md-3">
                    <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" 
                           value="<?php echo $_GET['fecha_inicio'] ?? ''; ?>">
                </div>
                <div class="col-md-3">
                    <label for="fecha_fin" class="form-label">Fecha Fin</label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin"
                           value="<?php echo $_GET['fecha_fin'] ?? ''; ?>">
                </div>
                <div class="col-md-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-select" id="estado" name="estado">
                        <option value="">Todos los estados</option>
                        <option value="pendiente" <?php echo ($_GET['estado'] ?? '') == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="aprobado" <?php echo ($_GET['estado'] ?? '') == 'aprobado' ? 'selected' : ''; ?>>Aprobado</option>
                        <option value="rechazado" <?php echo ($_GET['estado'] ?? '') == 'rechazado' ? 'selected' : ''; ?>>Rechazado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Generar Reporte
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Estadísticas -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-pie-chart"></i> Estadísticas por Estado</h5>
            </div>
            <div class="card-body">
                <div style="height: 250px; width: 100%;">
                    <canvas id="estadisticasChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="bi bi-info-circle"></i> Resumen General</h5>
            </div>
            <div class="card-body">
                <?php
                $totalTramites = array_sum(array_column($estadisticas, 'total'));
                $tramitesPendientes = 0;
                $tramitesAprobados = 0;
                $tramitesRechazados = 0;
                
                foreach ($estadisticas as $stat) {
                    if ($stat['estado'] == 'pendiente') $tramitesPendientes = $stat['total'];
                    if ($stat['estado'] == 'aprobado') $tramitesAprobados = $stat['total'];
                    if ($stat['estado'] == 'rechazado') $tramitesRechazados = $stat['total'];
                }
                ?>
                
                <div class="mb-3">
                    <h6 class="text-primary">Total de Trámites: <?php echo $totalTramites; ?></h6>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="badge bg-warning">Pendientes</span>
                    <strong><?php echo $tramitesPendientes; ?> (<?php echo $totalTramites > 0 ? round(($tramitesPendientes/$totalTramites)*100, 1) : 0; ?>%)</strong>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="badge bg-success">Aprobados</span>
                    <strong><?php echo $tramitesAprobados; ?> (<?php echo $totalTramites > 0 ? round(($tramitesAprobados/$totalTramites)*100, 1) : 0; ?>%)</strong>
                </div>
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="badge bg-danger">Rechazados</span>
                    <strong><?php echo $tramitesRechazados; ?> (<?php echo $totalTramites > 0 ? round(($tramitesRechazados/$totalTramites)*100, 1) : 0; ?>%)</strong>
                </div>
                
                <hr>
                
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="bi bi-clock"></i> 
                        Reporte generado: <?php echo date('d/m/Y H:i'); ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de resultados -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5><i class="bi bi-table"></i> Resultados del Reporte</h5>
        <div>
            <button class="btn btn-sm btn-success" onclick="exportarPDF()">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </button>
            <button class="btn btn-sm btn-primary" onclick="exportarExcel()">
                <i class="bi bi-file-earmark-excel"></i> Excel
            </button>
            <button class="btn btn-sm btn-info" onclick="exportarCSV()">
                <i class="bi bi-file-earmark-text"></i> CSV
            </button>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($reportes)): ?>
            <p class="text-muted text-center py-4">
                <i class="bi bi-inbox display-4 d-block mb-2"></i>
                No hay trámites que coincidan con los filtros seleccionados
            </p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Usuario</th>
                            <th>Estado</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reportes as $tramite): ?>
                        <tr>
                            <td><strong>#<?php echo $tramite['id']; ?></strong></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($tramite['fecha_creacion'])); ?></td>
                            <td><?php echo htmlspecialchars($tramite['tipo']); ?></td>
                            <td><?php echo htmlspecialchars($tramite['usuario_nombre']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $tramite['estado'] == 'aprobado' ? 'success' : ($tramite['estado'] == 'rechazado' ? 'danger' : 'warning'); ?>">
                                    <?php echo ucfirst($tramite['estado']); ?>
                                </span>
                            </td>
                            <td>
                                <small><?php echo htmlspecialchars($tramite['descripcion']); ?></small>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Contador de resultados -->
            <div class="mt-3">
                <p class="text-muted">
                    <i class="bi bi-list-check"></i> 
                    Mostrando <strong><?php echo count($reportes); ?></strong> trámites
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gráfico de estadísticas
    const estadisticas = <?php echo json_encode($estadisticas); ?>;
    
    if (estadisticas.length > 0) {
        const ctx = document.getElementById('estadisticasChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: estadisticas.map(stat => {
                    const estado = stat.estado;
                    return estado.charAt(0).toUpperCase() + estado.slice(1);
                }),
                datasets: [{
                    data: estadisticas.map(stat => stat.total),
                    backgroundColor: ['#ffc107', '#198754', '#dc3545'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true
                        }
                    },
                    title: {
                        display: true,
                        text: 'Distribución por Estado',
                        font: {
                            size: 14
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '60%'
            }
        });
    } else {
        document.getElementById('estadisticasChart').innerHTML = 
            '<p class="text-muted text-center py-4">No hay datos para mostrar</p>';
    }

    function exportarPDF() {
        alert('Función de exportación PDF - Para implementar con librerías como jsPDF');
        // window.print(); // Para impresión básica
    }

    function exportarExcel() {
        alert('Función de exportación Excel - Para implementar con librerías como SheetJS');
    }

    function exportarCSV() {
        const tabla = document.querySelector('table');
        let csv = [];
        
        // Headers
        const headers = [];
        tabla.querySelectorAll('thead th').forEach(th => {
            headers.push(th.textContent);
        });
        csv.push(headers.join(','));
        
        // Datos
        tabla.querySelectorAll('tbody tr').forEach(tr => {
            const row = [];
            tr.querySelectorAll('td').forEach(td => {
                // Limpiar texto y evitar comas problemáticas
                let text = td.textContent.replace(/,/g, ';').replace(/\n/g, ' ').trim();
                row.push(`"${text}"`);
            });
            csv.push(row.join(','));
        });
        
        const csvContent = "data:text/csv;charset=utf-8," + csv.join('\n');
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "reporte_tramites_<?php echo date('Y-m-d'); ?>.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Mostrar mensaje de éxito
        mostrarMensajeExportacion('CSV exportado correctamente');
    }
    
    function mostrarMensajeExportacion(mensaje) {
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
        alertDiv.innerHTML = `
            <i class="bi bi-check-circle"></i> ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            alertDiv.remove();
        }, 3000);
    }
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>