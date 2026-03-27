<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  body { font-family: 'DM Sans', sans-serif; }
  .navbar-custom {
    background: #1A1A2E !important;
    border-bottom: 2px solid #E63946;
    padding: 0.9rem 0;
  }
  .navbar-custom .navbar-brand { font-weight: 600; font-size: 1.1rem; color: #fff !important; }
  .navbar-custom .navbar-brand span {
    display: inline-block; background: #E63946; color: #fff;
    border-radius: 4px; padding: 1px 7px; font-size: 0.75rem;
    font-weight: 500; margin-right: 8px; vertical-align: middle;
    letter-spacing: 0.8px; text-transform: uppercase;
  }
  .navbar-custom .nav-link { color: #B0AFBB !important; font-size: 0.88rem; font-weight: 500; padding: 0.4rem 1rem !important; border-radius: 6px; transition: all 0.2s; }
  .navbar-custom .nav-link:hover { color: #fff !important; background: rgba(255,255,255,0.07); }
  .btn-nuevo { background: #E63946 !important; color: #fff !important; border-radius: 6px !important; font-size: 0.85rem !important; font-weight: 500 !important; padding: 0.35rem 1rem !important; }
  .btn-nuevo:hover { background: #c1121f !important; }
</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php?accion=index">
      <span>CRUD</span>Usuarios
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center gap-1">
        <li class="nav-item">
          <a class="nav-link" href="index.php?accion=index">Listar Usuarios</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn-nuevo" href="index.php?accion=create">+ Nuevo Usuario</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
    <main class="container">
