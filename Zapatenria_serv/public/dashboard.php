<?php
require_once __DIR__ . '/../includes/auth.php'; // valida sesión
$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Dashboard | Zapatería</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">Zapatería</a>
      <div class="d-flex ms-auto">
        <span class="navbar-text me-3">
          <?php echo htmlspecialchars($user['nombre']); ?> (<?php echo htmlspecialchars($user['rol']); ?>)
        </span>
        <a class="btn btn-outline-light btn-sm" href="logout.php">Salir</a>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <h1 class="h4 mb-3">Panel</h1>
    <div class="row g-3">
      <div class="col-md-4">
        <a class="text-decoration-none" href="#">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Registrar ticket</h5>
              <p class="card-text text-muted">Crear nueva orden de reparación.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-4">
        <a class="text-decoration-none" href="#">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Tickets activos</h5>
              <p class="card-text text-muted">Consultar y actualizar estatus.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="col-md-4">
        <a class="text-decoration-none" href="#">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="card-title">Reportes</h5>
              <p class="card-text text-muted">Ventas, servicios y más.</p>
            </div>
          </div>
        </a>
      </div>
    </div>
  </main>
</body>
</html>
