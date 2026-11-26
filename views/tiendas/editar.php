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

$datos   = $tienda;   // Formulario precargado
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = array_merge($_POST, ['id_tienda' => $id]);
    if (!csrfValido()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } else {
        $errores = $tiendaModel->validar($datos, false);
    }
    if (empty($errores)) {
        try {
            $tiendaModel->update($id, $datos);
            flash('success', 'Tienda actualizada correctamente.');
            redirigir('index.php');
        } catch (PDOException $e) {
            $errores['general'] = 'No se pudo actualizar la tienda.';
        }
    }
}

$pageTitle  = 'Editar tienda';
$activePage = 'tiendas';
$esNuevo    = false;
require_once __DIR__ . '/../../includes/header.php';
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
        <li class="breadcrumb-item active">Editar <?= e($id) ?></li>
    </ol>
</nav>

<div class="card">
    <div class="card-header py-3"><i class="bi bi-pencil-square me-1"></i>Editar tienda: <?= e($tienda['nombre_tienda']) ?></div>
    <div class="card-body">
        <?php if (isset($errores['general'])): ?>
            <div class="alert alert-danger"><?= e($errores['general']) ?></div>
        <?php endif; ?>
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
