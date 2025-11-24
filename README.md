# Sitio Web Personal - Andrés Alquinga

Sitio web desarrollado con HTML5, Bootstrap 5, PHP y MySQL.

https://misitioutpl.infinityfreeapp.com/index.php

## Contenido

- Página de inicio con información personal hobbies
- Página de contacto con formulario
- Guardado de mensajes en base de datos
- Panel de administracion de mensajes
- para ingresar al panel de administracion se debe dar click en el boton admin.


## Requisitos

- PHP 7.4 o superior
- MySQL
- Hosting gratuito compatible de InfinityFree.

## Base de datos

Ejecutar:

```sql
CREATE TABLE mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    nombre VARCHAR(100),
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (usuario, password_hash, nombre)
VALUES ('admin', '$2y$10$6nhINJcIiTgs4ZEDPuvh3ufkfVqt7GBPURhkhQtjQF5h4oYVJbFdK', 'administrador');
-- usuario admin password admin123