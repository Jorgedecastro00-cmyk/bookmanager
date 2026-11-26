<?php
/**
 * Formulario reutilizable de Tienda (crear / editar).
 * Variables: $datos (array), $errores (array), $esNuevo (bool)
 */
$campo = function (string $nombre) use ($errores): string {
    return isset($errores[$nombre]) ? 'is-invalid' : '';
};
$error = function (string $nombre) use ($errores): string {
    return isset($errores[$nombre]) ? '<div class="invalid-feedback">' . e($errores[$nombre]) . '</div>' : '';
};
?>
<form method="POST" novalidate>
    <?= csrfCampo() ?>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label" for="id_tienda">ID tienda <span class="text-danger">*</span></label>
            <input type="text" class="form-control <?= $campo('id_tienda') ?>" id="id_tienda" name="id_tienda"
                   maxlength="4" value="<?= old($datos, 'id_tienda') ?>" <?= $esNuevo ? 'required' : 'readonly' ?>>
            <?= $error('id_tienda') ?>
            <?php if ($esNuevo): ?><div class="form-text">Máx. 4 caracteres (ej. 7066).</div><?php endif; ?>
        </div>
        <div class="col-md-9">
            <label class="form-label" for="nombre_tienda">Nombre <span class="text-danger">*</span></label>
            <input type="text" class="form-control <?= $campo('nombre_tienda') ?>" id="nombre_tienda" name="nombre_tienda"
                   maxlength="40" value="<?= old($datos, 'nombre_tienda') ?>" required>
            <?= $error('nombre_tienda') ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="direccion_tienda">Dirección</label>
            <input type="text" class="form-control <?= $campo('direccion_tienda') ?>" id="direccion_tienda" name="direccion_tienda"
                   maxlength="40" value="<?= old($datos, 'direccion_tienda') ?>">
            <?= $error('direccion_tienda') ?>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="ciudad">Ciudad</label>
            <input type="text" class="form-control <?= $campo('ciudad') ?>" id="ciudad" name="ciudad"
                   maxlength="20" value="<?= old($datos, 'ciudad') ?>">
            <?= $error('ciudad') ?>
        </div>
        <div class="col-md-1">
            <label class="form-label" for="estado">Estado</label>
            <input type="text" class="form-control text-uppercase <?= $campo('estado') ?>" id="estado" name="estado"
                   maxlength="2" value="<?= old($datos, 'estado') ?>">
            <?= $error('estado') ?>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="cod_postal">Código postal</label>
            <input type="text" class="form-control <?= $campo('cod_postal') ?>" id="cod_postal" name="cod_postal"
                   maxlength="5" inputmode="numeric" value="<?= old($datos, 'cod_postal') ?>">
            <?= $error('cod_postal') ?>
        </div>
    </div>
    <hr class="my-4">
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
