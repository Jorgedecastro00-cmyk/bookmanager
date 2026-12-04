<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id     = (string)($_GET['id'] ?? '');
$tienda = $tiendaModel->getById($id);
if ($tienda === null) {
    flash('warning', 'La tienda solicitada no existe.');
    redirigir('index.php');
}

// Ejecución (solo por POST, tras la confirmación)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) {
        flash('danger', 'Solicitud inválida. Intenta de nuevo.');
        redirigir('index.php');
    }
    try {
        $tiendaModel->delete($id);
        flash('success', 'Tienda "' . $tienda['nombre_tienda'] . '" eliminada.');
    } catch (PDOException $e) {
        // Código 23000: violación de integridad (la tienda tiene ventas/descuentos asociados)
        flash('danger', $e->getCode() === '23000'
            ? 'No se puede eliminar: la tienda tiene registros relacionados (ventas o descuentos).'
            : 'No se pudo eliminar la tienda.');
    }
    redirigir('index.php');
}

$ventas = $tiendaModel->contarVentas($id);

$pageTitle  = 'Eliminar tienda';
$activePage = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-start border-danger border-4">
            <div class="card-body p-4 text-center">
                <i class="bi bi-exclamation-triangle text-danger" style="font-size:3rem"></i>
                <h2 class="h5 mt-3">¿Eliminar esta tienda?</h2>
                <p class="text-muted mb-4">Esta acción no se puede deshacer.</p>

                <dl class="row text-start small mb-4">
                    <dt class="col-4">ID</dt>        <dd class="col-8"><?= e($tienda['id_tienda']) ?></dd>
                    <dt class="col-4">Nombre</dt>    <dd class="col-8"><?= e($tienda['nombre_tienda']) ?></dd>
                    <dt class="col-4">Dirección</dt> <dd class="col-8"><?= e($tienda['direcc_tienda']) ?: '—' ?></dd>
                    <dt class="col-4">Ciudad</dt>    <dd class="col-8"><?= e($tienda['ciudad']) ?: '—' ?></dd>
                </dl>

                <?php if ($ventas > 0): ?>
                    <div class="alert alert-warning text-start small">
                        <i class="bi bi-info-circle me-1"></i>
                        Esta tienda tiene <strong><?= $ventas ?></strong> orden(es) de venta registradas.
                        Esas ventas permanecerán en la base de datos sin la tienda asociada.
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
