<?php
$usuarios = $usuarios ?? [];
?>

<div class="card mb-4">
    <div class="card-header">
        Crear Usuario
    </div>

    <div class="card-body">

        <form action="usuarios/add"
              method="post">

            <div class="mb-3">

                <label class="form-label">
                    Nombre
                </label>

                <input type="text"
                       name="nombre"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Login
                </label>

                <input type="text"
                       name="login"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                Guardar Usuario

            </button>

        </form>

    </div>
</div>

<div class="card">

    <div class="card-header">
        Lista de Usuarios
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Login</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>

            <?php foreach ($usuarios as $item): ?>

                <tr>

                    <td>
                        <?= $item['id']; ?>
                    </td>

                    <td>
                        <?= $item['nombre']; ?>
                    </td>

                    <td>
                        <?= $item['login']; ?>
                    </td>

                    <td>

                        <a href="usuarios/edit/<?= $item['id']; ?>"
                           class="btn btn-warning btn-sm">

                            Editar

                        </a>

                        <a href="usuarios/delete/<?= $item['id']; ?>"
                           class="btn btn-danger btn-sm">

                            Borrar

                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>