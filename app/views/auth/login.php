<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="text-center"><i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i> Registro exitoso. Ahora puedes iniciar sesión.
                    </div>
                <?php endif; ?>
                
                <form action="?page=login" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required value="admin@universidad.edu">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required value="password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Ingresar
                    </button>
                </form>
                <div class="text-center mt-3">
                    <a href="?page=register">¿No tienes cuenta? Regístrate</a>
                </div>
                
                <!-- Datos de prueba -->
                <div class="mt-4 p-3 bg-light rounded">
                    <h6><i class="bi bi-info-circle"></i> Datos de prueba:</h6>
                    <p class="mb-1"><strong>Admin:</strong> admin@universidad.edu / password</p>
                    <small class="text-muted">El usuario admin ya existe en la base de datos</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>