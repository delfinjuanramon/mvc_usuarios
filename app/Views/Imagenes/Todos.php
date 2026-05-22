<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Administración de imágenes</h2>

        <a href="<?= base_url('imagenes/crear'); ?>" class="btn btn-success">
            Subir imagen
        </a>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Fecha de subida</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($imagenes)): ?>
                <?php foreach ($imagenes as $imagen): ?>
                    <tr>
                        <td><?= $imagen['id']; ?></td>

                        <td>
                            <img src="<?= base_url('uploads/imagenes/' . $imagen['archivo']); ?>" 
                                alt="<?= esc($imagen['titulo']); ?>" 
                                width="100">
                        </td>

                        <td><?= esc($imagen['titulo']); ?></td>

                        <td><?= esc($imagen['descripcion']); ?></td>

                        <td><?= $imagen['fecha_subida']; ?></td>

                        <td>
                            <a href="<?= base_url('imagenes/borrar/' . $imagen['id']); ?>" 
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Deseas eliminar esta imagen?');">
                                Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">
                        No hay imágenes registradas.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>