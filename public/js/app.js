// Funciones JavaScript para el sistema de trámites

// Confirmación antes de acciones importantes
function confirmarAccion(mensaje) {
    return confirm(mensaje || '¿Está seguro de realizar esta acción?');
}

// Validación de formularios
function validarFormularioTramite() {
    const tipo = document.getElementById('tipo');
    const descripcion = document.getElementById('descripcion');
    
    if (!tipo.value) {
        alert('Por favor seleccione el tipo de trámite');
        tipo.focus();
        return false;
    }
    
    if (!descripcion.value.trim()) {
        alert('Por favor ingrese una descripción');
        descripcion.focus();
        return false;
    }
    
    return true;
}

// Mensajes temporales
function mostrarMensajeTemporal(mensaje, tipo = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${tipo} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.querySelector('.container').prepend(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Inicializaciones cuando el documento está listo
document.addEventListener('DOMContentLoaded', function() {
    // Auto-ocultar alerts después de 5 segundos
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});