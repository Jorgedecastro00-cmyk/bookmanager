<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id     = (string)($_GET['id'] ?? '');
$titulo = $tituloModel->getById($id);
if ($titulo === null) {
    flash('warning', 'El título solicitado no existe.');
    redirigir('index.php');
}

// Ejecución (solo por POST, tras la confirmación)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) {
        flash('danger', 'Solicitud inválida. Intenta de nuevo.');
        redirigir('index.php');
    }
    try {
        $tituloModel->delete($id);
        flash('success', 'Título "' . $titulo['titulo'] . '" eliminado.');
    } catch (PDOException $e) {
        flash('danger', $e->getCode() === '23000'
            ? 'No se puede eliminar: el título tiene registros relacionados (ventas o autores).'
            : 'No se pudo eliminar el título.');
    }
    redirigir('index.php');
}

$ventas = $tituloModel->contarVentas($id);

$pageTitle  = 'Eliminar título';
$activePage = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-start border-danger border-4">
            <div class="card-body p-4 text-center">
                <i class="bi bi-exclamation-triangle text-danger" style="font-size:3rem"></i>
                <h2 class="h5 mt-3">¿Eliminar este título?</h2>
                <p class="text-muted mb-4">Esta acción no se puede deshacer.</p>

                <dl class="row text-start small mb-4">
                    <dt class="col-4">ID</dt>        <dd class="col-8"><?= e($titulo['id_titulo']) ?></dd>
                    <dt class="col-4">Título</dt>    <dd class="col-8"><?= e($titulo['titulo']) ?></dd>
                    <dt class="col-4">Editorial</dt> <dd class="col-8"><?= e($titulo['nombre_pub'] ?? '—') ?></dd>
                    <dt class="col-4">Precio</dt>    <dd class="col-8"><?= dinero($titulo['precio']) ?></dd>
                </dl>

                <?php if ($ventas > 0): ?>
                    <div class="alert alert-warning text-start small">
                        <i class="bi bi-info-circle me-1"></i>
                        Este título aparece en <strong><?= $ventas ?></strong> línea(s) de venta.
                        Esas ventas permanecerán en la base de datos sin el título asociado.
                    </div>
                <?php endif; ?>

                <form method="POST" class="d-flex justify-content-center gap-2">
                    <?= csrfCampo() ?>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Sí, eliminar</button>
                    <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
