<?php include __DIR__ . '/../templates/header.php'; ?>

<div class="row mb-3">
    <div class="col-md-8">
        <h1>Lista de Usuarios</h1>
    </div>
    <div class="col-md-4">
        <form method="GET" action="index.php" class="d-flex">
            <input type="hidden" name="accion" value="index">
            <input type="text" name="buscar" class="form-control me-2" 
                   placeholder="Buscar por nombre..." 
                   value="<?php echo isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : ''; ?>">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <?php if (isset($_GET['buscar']) && !empty($_GET['buscar'])): ?>
                <a href="index.php?accion=index" class="btn btn-secondary ms-1">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if (isset($_GET['buscar']) && !empty($_GET['buscar'])): ?>
    <div class="alert alert-info">
        Resultados para: <strong><?php echo htmlspecialchars($_GET['buscar']); ?></strong>
        (<?php echo count($usuarios); ?> encontrados)
    </div>
<?php endif; ?>

<?php if (empty($usuarios)): ?>
    <div class="alert alert-warning">No se encontraron usuarios.</div>
<?php else: ?>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Correo</th>
                <th>Celular</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?php echo $usuario['id']; ?></td>
                    <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['apellido']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['correo']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['celular'] ?? '-'); ?></td>
                    <td>
                        <a href="index.php?accion=show&id=<?php echo $usuario['id']; ?>" 
                           class="btn btn-sm btn-info">Ver</a>
                        <a href="index.php?accion=edit&id=<?php echo $usuario['id']; ?>" 
                           class="btn btn-sm btn-warning">Editar</a>
                        <a href="index.php?accion=delete&id=<?php echo $usuario['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este usuario?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<a href="index.php?accion=create" class="btn btn-success">Nuevo Usuario</a>

<?php include __DIR__ . '/../templates/footer.php'; ?>
