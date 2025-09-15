<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Si ya está logueado, manda al dashboard
if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

// CSRF simple
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf     = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $csrf)) {
        $errores[] = 'Solicitud inválida (CSRF). Recarga la página.';
    }

    if ($usuario === '' || $password === '') {
        $errores[] = 'Usuario y contraseña son obligatorios.';
    }

    if (!$errores) {
        $sql = "SELECT id, nombre, usuario, password, rol
                FROM usuarios
                WHERE usuario = ?
                LIMIT 1";
        $stmt = $mysqli->prepare($sql);
        if (!$stmt) {
            $errores[] = 'Error interno (prep).';
        } else {
            $stmt->bind_param('s', $usuario);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                if ($password === $row['password']) {
                    // Login OK → guarda la sesión
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id'      => (int)$row['id'],
                        'nombre'  => $row['nombre'],
                        'usuario' => $row['usuario'],
                        'rol'     => $row['rol']
                    ];
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $errores[] = 'Credenciales inválidas.';
                }
            } else {
                $errores[] = 'Credenciales inválidas.';
            }
            $stmt->close();
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login | Zapatería</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- (Opcional) Bootstrap vía CDN para estilos rápidos -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-sm-10 col-md-6 col-lg-4">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h1 class="h4 mb-3 text-center">Acceso al sistema</h1>

            <?php if ($errores): ?>
              <div class="alert alert-danger">
                <?php foreach ($errores as $e) echo "<div>- " . htmlspecialchars($e) . "</div>"; ?>
              </div>
            <?php endif; ?>

            <form method="post" autocomplete="off" novalidate>
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
              <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" name="usuario" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button class="btn btn-primary w-100" type="submit">Entrar</button>
            </form>
          </div>
        </div>
        <p class="text-center text-muted mt-3 mb-0" style="font-size:.9rem;">
          Zapatería • PHP + MySQL
        </p>
      </div>
    </div>
  </div>
</body>
</html>
