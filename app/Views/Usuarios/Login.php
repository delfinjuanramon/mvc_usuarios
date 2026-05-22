<?php

$session = session();

helper(['url', 'cookie']);

$error = $session->getFlashdata('error');

$ultimoLogin = get_cookie('ultimo_login') ?? '';

?>

<div class="card mx-auto"
    style="max-width: 450px;">

    <div class="card-header text-center">

        Acceso de Usuario

    </div>

    <div class="card-body">

        <?php if ($error): ?>

            <div class="alert alert-danger">

                <?= $error; ?>

            </div>

        <?php endif; ?>

        <form action="<?= base_url('login'); ?>"
            method="post">

            <div class="mb-3">

                <label class="form-label">

                    Login

                </label>

                <input type="text"
                    name="login"
                    class="form-control"
                    value="<?= esc($ultimoLogin); ?>"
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
                    class="btn btn-primary w-100">

                Ingresar

            </button>

        </form>

    </div>

</div>