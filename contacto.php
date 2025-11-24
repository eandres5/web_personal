<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto - Andrés A.</title>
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
<div class="hero_noback py-5" style="margin-top: 50px;">

    <div class="container">
         <h2 class="text-center fw-bold mb-4">Contáctame</h2>

    <div class="card shadow mx-auto" style="max-width: 600px;">
        <div class="card-body">

            <form action="procesar_contacto.php" method="POST">

                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre</label>
                    <input type="text" class="form-control" name="nombre" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Correo</label>
                    <input type="email" class="form-control" name="correo" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Mensaje</label>
                    <textarea class="form-control" rows="5" name="mensaje" required></textarea>
                </div>

                <button class="btn btn-primary w-100">Enviar mensaje</button>

            </form>

        </div>
    </div>
    </div>
</div>

<footer class="bg-dark text-white text-center p-3">
    © 2025 Andrés A.
</footer>

</body>
</html>