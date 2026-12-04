<?php
/**
 * Formulario reutilizable de Título (crear / editar).
 * Variables: $datos, $errores, $esNuevo, $publicadores
 */
$campo = function (string $nombre) use ($errores): string {
    return isset($errores[$nombre]) ? 'is-invalid' : '';
};
$error = function (string $nombre) use ($errores): string {
    return isset($errores[$nombre]) ? '<div class="invalid-feedback">' . e($errores[$nombre]) . '</div>' : '';
};
// La fecha en BD puede venir como "Y-m-d H:i:s": el input date necesita "Y-m-d"
$fecha = isset($datos['fecha_pub']) && $datos['fecha_pub'] !== '' ? substr((string)$datos['fecha_pub'], 0, 10) : '';
?>
<form method="POST" novalidate>
    <?= csrfCampo() ?>
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label" for="id_titulo">ID título <span class="text-danger">*</span></label>
            <input type="text" class="form-control text-uppercase <?= $campo('id_titulo') ?>" id="id_titulo" name="id_titulo"
                   maxlength="6" value="<?= old($datos, 'id_titulo') ?>" <?= $esNuevo ? 'required' : 'readonly' ?>>
            <?= $error('id_titulo') ?>
            <?php if ($esNuevo): ?><div class="form-text">Máx. 6 caracteres (ej. BU1032).</div><?php endif; ?>
        </div>
        <div class="col-md-9">
            <label class="form-label" for="titulo">Título <span class="text-danger">*</span></label>
            <input type="text" class="form-control <?= $campo('titulo') ?>" id="titulo" name="titulo"
                   maxlength="60" value="<?= old($datos, 'titulo') ?>" required>
            <?= $error('titulo') ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="id_pub">Editorial <span class="text-danger">*</span></label>
            <!-- Reto: select cargado desde la tabla publicadores -->
            <select class="form-select <?= $campo('id_pub') ?>" id="id_pub" name="id_pub" required>
                <option value="">— Selecciona una editorial —</option>
                <?php foreach ($publicadores as $p): ?>
                    <option value="<?= e($p['id_pub']) ?>" <?= ($datos['id_pub'] ?? '') === $p['id_pub'] ? 'selected' : '' ?>>
                        <?= e($p['nombre_pub']) ?> (<?= e($p['id_pub']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $error('id_pub') ?>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="tipo">Tipo <span class="text-danger">*</span></label>
            <select class="form-select <?= $campo('tipo') ?>" id="tipo" name="tipo">
                <?php foreach (Titulo::TIPOS as $valor => $texto): ?>
                    <option value="<?= e($valor) ?>" <?= trim($datos['tipo'] ?? 'UNDECIDED') === $valor ? 'selected' : '' ?>><?= e($texto) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $error('tipo') ?>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="fecha_pub">Fecha de publicación <span class="text-danger">*</span></label>
            <input type="date" class="form-control <?= $campo('fecha_pub') ?>" id="fecha_pub" name="fecha_pub"
                   value="<?= e($fecha) ?>" required>
            <?= $error('fecha_pub') ?>
        </div>

        <div class="col-md-3">
            <label class="form-label" for="precio">Precio</label>
            <div class="input-group has-validation">
                <span class="input-group-text">$</span>
                <input type="number" step="0.01" min="0" class="form-control <?= $campo('precio') ?>" id="precio" name="precio"
                       value="<?= old($datos, 'precio') ?>">
                <?= $error('precio') ?>
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="avance">Avance (anticipo)</label>
            <div class="input-group has-validation">
                <span class="input-group-text">$</span>
                <input type="number" step="0.01" min="0" class="form-control <?= $campo('avance') ?>" id="avance" name="avance"
                       value="<?= old($datos, 'avance') ?>">
                <?= $error('avance') ?>
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="total_ventas">Total de ventas</label>
            <input type="number" min="0" class="form-control <?= $campo('total_ventas') ?>" id="total_ventas" name="total_ventas"
                   value="<?= old($datos, 'total_ventas') ?>">
            <?= $error('total_ventas') ?>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="contrato">Contrato</label>
            <select class="form-select <?= $campo('contrato') ?>" id="contrato" name="contrato">
                <option value="1" <?= (string)($datos['contrato'] ?? '0') === '1' ? 'selected' : '' ?>>Sí, firmado</option>
                <option value="0" <?= (string)($datos['contrato'] ?? '0') !== '1' ? 'selected' : '' ?>>No</option>
            </select>
            <?= $error('contrato') ?>
        </div>

        <div class="col-12">
            <label class="form-label" for="notas">Notas</label>
            <textarea class="form-control <?= $campo('notas') ?>" id="notas" name="notas" rows="3" maxlength="255"><?= old($datos, 'notas') ?></textarea>
            <?= $error('notas') ?>
        </div>
    </div>
    <hr class="my-4">
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Guardar</button>
        <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
