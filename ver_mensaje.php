<?php
session_start();
require "./conexion.php";
if (empty($_SESSION['admin_logged'])) {
    header("Location: login.php");
    exit;
}
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT id, nombre, correo, mensaje, fecha FROM mensajes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$msg = $res->fetch_assoc();
$stmt->close();
if (!$msg) {
    die("Mensaje no encontrado.");
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ver Mensaje #<?=$msg['id']?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <a href="dashboard.php" class="btn btn-secondary mb-3">← Volver</a>
  <div class="card shadow">
    <div class="card-body">
      <h5><?=htmlspecialchars($msg['nombre'])?> <small class="text-muted">&lt;<?=htmlspecialchars($msg['correo'])?>&gt;</small></h5>
      <p class="text-muted">Enviado: <?=$msg['fecha']?></p>
      <hr>
      <p style="white-space:pre-wrap;"><?=nl2br(htmlspecialchars($msg['mensaje']))?></p>
      <a href="dashboard.php?delete=<?=$msg['id']?>" class="btn btn-danger" onclick="return confirm('Eliminar mensaje?')">Eliminar</a>
    </div>
  </div>
</div>
</body>
</html>