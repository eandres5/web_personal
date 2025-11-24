<?php
session_start();
require "./conexion.php";

if (empty($_SESSION['admin_logged'])) {
    header("Location: login.php");
    exit;
}

// eliminar mensaje si se pide
if (isset($_GET['delete'])) {
    $idDel = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM mensajes WHERE id = ?");
    $stmt->bind_param("i", $idDel);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit;
}

// obtener mensajes (últimos 100)
$stmt = $conn->prepare("SELECT id, nombre, correo, mensaje, fecha FROM mensajes ORDER BY fecha DESC LIMIT 200");
$stmt->execute();
$res = $stmt->get_result();
$mensajes = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Admin - Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand">Admin - <?=htmlspecialchars($_SESSION['admin_user'])?></a>
    <div>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <h3>Mensajes recibidos <small class="text-muted">(Últimos)</small></h3>

  <?php if(empty($mensajes)): ?>
    <div class="alert alert-info">No hay mensajes todavía.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th><th>Nombre</th><th>Correo</th><th>Mensaje</th><th>Fecha</th><th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($mensajes as $m): ?>
            <tr>
              <td><?= $m['id'] ?></td>
              <td><?= htmlspecialchars($m['nombre']) ?></td>
              <td><a href="mailto:<?=htmlspecialchars($m['correo'])?>"><?=htmlspecialchars($m['correo'])?></a></td>
              <td style="max-width:400px; white-space:pre-wrap;"><?= nl2br(htmlspecialchars($m['mensaje'])) ?></td>
              <td><?= $m['fecha'] ?></td>
              <td>
                <a class="btn btn-sm btn-outline-primary" href="ver_mensaje.php?id=<?=$m['id']?>">Ver</a>
                <a class="btn btn-sm btn-outline-danger" href="dashboard.php?delete=<?=$m['id']?>" onclick="return confirm('Eliminar mensaje?')">Eliminar</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>

</div>

</body>
</html>