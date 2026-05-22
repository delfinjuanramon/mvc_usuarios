<?php
$usuario = $usuario ?? [
    'id' => '',
    'nombre' => '',
    'login' => '',
    'password' => ''
];

$id = htmlspecialchars($usuario['id'] ?? '', ENT_QUOTES, 'UTF-8');
$nombre = htmlspecialchars($usuario['nombre'] ?? '', ENT_QUOTES, 'UTF-8');
$login = htmlspecialchars($usuario['login'] ?? '', ENT_QUOTES, 'UTF-8');
$password = htmlspecialchars($usuario['password'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<div class="card">

    <div class="card-header">
        Editar Usuario
    </div>

    <div class="card-body">

        <form action="/plb/mvc_usuarios/public/usuarios/edit/<?php echo $id; ?>"
              method="post">

            <input type="hidden"
                   name="id"
                   value="<?php echo $id; ?>">

            <div class="mb-3">

                <label class="form-label">
                    Nombre
                </label>

                <input type="text"
                       name="nombre"
                       class="form-control"
                       value="<?php echo $nombre; ?>"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Login
                </label>

                <input type="text"
                       name="login"
                       class="form-control"
                       value="<?php echo $login; ?>"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <input type="text"
                       name="password"
                       class="form-control"
                       value="<?php echo $password; ?>"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-success">

                Actualizar Usuario

            </button>

            <a href="/plb/mvc_usuarios/public/usuarios"
               class="btn btn-secondary">

                Cancelar

            </a>

        </form>

    </div>

</div>