<?php
session_start();
require "./conexion.php";

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($usuario === '' || $password === '') {
        $err = 'Ingrese usuario y contraseña.';
    } else {
        $stmt = $conn->prepare("SELECT id, usuario, password_hash, nombre FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password_hash'])) {
                $_SESSION['admin_logged'] = true;
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_user'] = $row['usuario'];
                $_SESSION['admin_name'] = $row['nombre'];
                header("Location: dashboard.php");
                exit;
            } else {
                $err = 'Credenciales incorrectas.';
            }
        } else {
            $err = 'Credenciales incorrectas.';
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Admin - Login</title>
  <link href="../assets/css/styles.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Andres A.</a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div id="nav" class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container" style="max-width:420px; margin-top: 150px;">
    <div class="card shadow">
      <div class="card-body">
        <h4 class="card-title mb-3">Panel Admin - Login</h4>

        <?php if($err): ?>
          <div class="alert alert-danger"><?=htmlspecialchars($err)?></div>
        <?php endif; ?>

        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input name="usuario" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input name="password" type="password" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100">Entrar</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>