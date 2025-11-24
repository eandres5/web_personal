<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portafolio - Andrés A.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/styles.css" rel="stylesheet">
    <!-- AOS CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Andres A.</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#sobre">Sobre mí</a></li>
        <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
        <li class="nav-item"><a class="nav-link" href="#proyectos">Proyectos</a></li>
        <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>
<section class="hero" data-aos="fade-up">
    <div class="container">
        <h1 class="fw-bold display-4">Hola, soy Andrés</h1>
        <p class="lead">Soy estudiante en la carrera de TI en la UTPL, me apasiona este mundo de la tecnología en especial la programación.</p>
        <a href="contacto.php" class="btn btn-primary btn-lg mt-3">Contáctame</a>
    </div>
</section>

<section id="sobre" class="hero_noback py-5" data-aos="fade-right">

    <div class="container">
        <h2 class="section-title">Sobre mí</h2>
        <div class="row align-items-center">

            <div class="col-md-4 text-center">
                <img src="assets/img/perfil.jpeg" class="rounded-circle shadow" width="250" alt="">
            </div>

            <div class="col-md-8">
                <p class="lead">
                    Me gusta aprender sobre programación.
                </p>

                <h4>Hobbies</h4>
                <ul>
                    <li>Ir al gimnasio 🏋️‍♂️, sobre todo por salud.</li>
                    <li>Juegos en linea 🎮, cuando tengo tiempo suelo jugar con amigos.</li>
                    <li>Escuchar música, me encanta la música siento que es algo fundamental mientras hago alguna actividad.</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<section id="skills" class="hero py-5">
    <div class="container">
        <h2 class="section-title text-center">Skills</h2>

        <h5 class="text-center">Tengo conocimientos en algunos lenguajes de programación como </h5>

        <div class="row mt-4">

        <div class="col-md-4">
            <div class="card project-card shadow" data-aos="flip-left">
                <img src="https://www.php.net/manual/es/images/c0d23d2d6769e53e24a1b3136c064577-php_logo.png" class="card-img-top">
                <div class="card-body">
                    <h5>PHP</h5>
                    <p>Lenguaje para el desarrollo de aplicados web.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card project-card shadow" data-aos="flip-left">
                <img src="https://jugnicaragua.org/wp-content/uploads/2022/10/image-1-1024x570.png" class="card-img-top">
                <div class="card-body">
                    <h5>JAVA</h5>
                    <p>Lenguaje de programación orientado a objetos.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card project-card shadow" data-aos="flip-left">
                <img src="https://dbconvert.com/blog/content/images/2023/02/mysql-vs-postgresql.png" class="card-img-top">
                <div class="card-body">
                    <h5>Mysql/Postgresql</h5>
                    <p>Bases de datos realacionales.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="proyectos" class="hero_noback py-5">
    <div class="container">
        <h2 class="section-title text-center">Proyectos</h2>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card project-card shadow" data-aos="flip-left">
                    <img src="https://images.pexels.com/photos/1092644/pexels-photo-1092644.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=500" class="card-img-top">
                    <div class="card-body">
                        <h5>App Movil</h5>
                        <p>Aplicación movil para el consumo y visualización de peliculas.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card project-card shadow" data-aos="flip-left">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTlMILByYNIHakuRYyoJ88MSI3_fOdr9c1_mQ&s" class="card-img-top">
                    <div class="card-body">
                        <h5>CRUD con JAVA</h5>
                        <p>API para CRUD de gestion de tienda.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card project-card shadow" data-aos="flip-left">
                    <img src="https://static.vecteezy.com/system/resources/previews/002/111/093/non_2x/customer-relationship-management-concept-vector.jpg" class="card-img-top">
                    <div class="card-body">
                        <h5>Diseño aplicacion web de clientes</h5>
                        <p>Diseño html para gestion de clientes.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<footer class="bg-dark text-white text-center p-3">
    © 2025 Andrés A. - Portafolio
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true
  });
</script>
</body>
</html>