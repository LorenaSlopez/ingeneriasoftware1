<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="text-center"><i class="bi bi-plus-circle"></i> Nuevo Trámite</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="?page=create_tramite" method="POST" onsubmit="return validarFormularioTramite()">
                    <input type="hidden" name="action" value="crear_tramite">
                    
                    <div class="mb-3">
                        <label for="tipo" class="form-label"><i class="bi bi-card-checklist"></i> Tipo de Trámite</label>
                        <select class="form-select" id="tipo" name="tipo" required>
                            <option value="">Seleccionar tipo de trámite...</option>
                            <option value="Certificado de Estudios">Certificado de Estudios</option>
                            <option value="Constancia de Matrícula">Constancia de Matrícula</option>
                            <option value="Historial Académico">Historial Académico</option>
                            <option value="Solicitud de Beca">Solicitud de Beca</option>
                            <option value="Convalidación de Materias">Convalidación de Materias</option>
                            <option value="Traslado de Carrera">Traslado de Carrera</option>
                            <option value="Constancia de Egresado">Constancia de Egresado</option>
                            <option value="Otro">Otro Trámite</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label"><i class="bi bi-text-paragraph"></i> Descripción Detallada</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4" 
                                  placeholder="Describe detalladamente el motivo de tu solicitud, incluyendo información relevante..." 
                                  required></textarea>
                        <div class="form-text">Sé específico en tu descripción para un procesamiento más rápido.</div>
                    </div>

                    <!-- NUEVO: Adjuntar archivos -->
                    <div class="mb-3">
                        <label for="archivo" class="form-label"><i class="bi bi-paperclip"></i> Documentos de Apoyo (Opcional)</label>
                        <input type="file" class="form-control" id="archivo" name="archivo" 
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <div class="form-text">Formatos permitidos: PDF, JPG, PNG, DOC, DOCX. Tamaño máximo: 5MB</div>
                    </div>

                    <!-- NUEVO: Prioridad -->
                    <div class="mb-3">
                        <label for="prioridad" class="form-label"><i class="bi bi-flag"></i> Prioridad</label>
                        <select class="form-select" id="prioridad" name="prioridad">
                            <option value="media">Prioridad Normal</option>
                            <option value="alta">Alta Prioridad (Urgente)</option>
                            <option value="baja">Baja Prioridad</option>
                        </select>
                        <div class="form-text">Selecciona "Alta Prioridad" solo para casos realmente urgentes.</div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send-check"></i> Enviar Solicitud de Trámite
                        </button>
                        <a href="?page=tramites" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver a la Lista
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>