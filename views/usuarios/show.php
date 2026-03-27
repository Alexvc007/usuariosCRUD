<?php include __DIR__ . '/../templates/header.php'; ?>

<h1>Detalles del Usuario</h1>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>ID:</strong> <?php echo htmlspecialchars($usuario['id']); ?></p>
                <p><strong>Nombre:</strong> <?php echo htmlspecialchars($usuario['nombre']); ?></p>
                <p><strong>Apellido:</strong> <?php echo htmlspecialchars($usuario['apellido']); ?></p>
                <p><strong>Correo:</strong> <?php echo htmlspecialchars($usuario['correo']); ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Celular:</strong> <?php echo htmlspecialchars($usuario['celular'] ?? '-'); ?></p>
                <p><strong>Creado:</strong> <?php echo htmlspecialchars($usuario['creado_en']); ?></p>
                <p><strong>Actualizado:</strong> <?php echo htmlspecialchars($usuario['actualizado_en']); ?></p>
            </div>
        </div>
    </div>
</div>

<a href="index.php?accion=index" class="btn btn-secondary mt-3">Volver</a>
<a href="index.php?accion=edit&id=<?php echo $usuario['id']; ?>" class="btn btn-warning mt-3">Editar</a>
<a href="index.php?accion=delete&id=<?php echo $usuario['id']; ?>" class="btn btn-danger mt-3" onclick="return confirm('¿Está seguro de eliminar este usuario?')">Eliminar</a>

<?php include __DIR__ . '/../templates/footer.php'; ?>
