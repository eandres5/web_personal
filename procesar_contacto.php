<?php
require "conexion.php";

$nombre  = $_POST['nombre'];
$correo  = $_POST['correo'];
$mensaje = $_POST['mensaje'];

$stmt = $conn->prepare("INSERT INTO mensajes(nombre, correo, mensaje) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $correo, $mensaje);
$stmt->execute();
$stmt->close();

// Envío de correo
$para = $correo;
$asunto = "Gracias por contactarme, $nombre";
$texto = "Hola $nombre,\n\nGracias por tu mensaje. Te estaré respondiendo muy pronto.\n\nSaludos,\nAndrés";
$headers = "From: no-reply@tusitio.com";

mail($para, $asunto, $texto, $headers);

header("Location: gracias.php");
exit;
?>