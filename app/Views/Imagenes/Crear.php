<div class="container mt-4">

    <h2>Subir nueva imagen</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error'); ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success'); ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('imagenes/guardar'); ?>" method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" name="titulo" id="titulo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="archivo" class="form-label">Imagen</label>

            <input type="file"
                   name="archivo"
                   id="archivo"
                   class="form-control"
                   accept=".jpg,.jpeg,.png,.gif,.bmp"
                   required>

            <small class="text-muted">
                Formatos permitidos: JPG, JPEG, PNG, GIF y BMP.
                Tamaño máximo: 5 MB.
            </small>
        </div>

        <div class="mt-4">

        <button type="submit" class="btn btn-primary">
            Guardar imagen
        </button>

        <a href="<?= base_url('imagenes'); ?>" class="btn btn-secondary">
            Cancelar
        </a>

</div>

    </form>

</div>