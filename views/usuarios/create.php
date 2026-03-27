<?php include __DIR__ . '/../templates/header.php'; ?>

<h1>Nuevo Usuario</h1>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" action="index.php?accion=create">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required
                   value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label for="apellido" class="form-label">Apellido *</label>
            <input type="text" name="apellido" id="apellido" class="form-control" required
                   value="<?php echo isset($_POST['apellido']) ? htmlspecialchars($_POST['apellido']) : ''; ?>">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="correo" class="form-label">Correo *</label>
            <input type="email" name="correo" id="correo" class="form-control" required
                   value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label for="celular" class="form-label">Celular</label>
            <input type="text" name="celular" id="celular" class="form-control"
                   value="<?php echo isset($_POST['celular']) ? htmlspecialchars($_POST['celular']) : ''; ?>">
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php?accion=index" class="btn btn-secondary">Cancelar</a>
</form>

<?php include __DIR__ . '/../templates/footer.php'; ?>
