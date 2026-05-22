<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Usuarios MVC</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-4">

    <h1 class="text-center mb-4">
        Administración de Usuarios MVC
    </h1>

    <?php if (session()->get('usuario_logueado')): ?>

        <nav class="navbar navbar-expand-lg navbar-dark bg-dark rounded mb-4">

            <div class="container-fluid">

                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?= base_url('usuarios'); ?>">

                            Usuarios

                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="<?= base_url('imagenes'); ?>">

                            Imágenes

                        </a>
                    </li>

                </ul>

            </div>

        </nav>

        <div class="alert alert-info d-flex justify-content-between align-items-center">

            <span>
                Sesión iniciada como:
                <strong><?= session()->get('usuario_nombre'); ?></strong>
            </span>

            <a href="<?= base_url('logout'); ?>"
               class="btn btn-danger btn-sm">

                Cerrar sesión

            </a>

        </div>

    <?php endif; ?>