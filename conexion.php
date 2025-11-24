<?php
$host = "sql103.infinityfree.com";
$user = "if0_40492914"; 
$pass = "99qxmgur95oKmE";
$db   = "if0_40492914_web_personal";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
