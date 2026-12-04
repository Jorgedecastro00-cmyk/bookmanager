<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$datos   = ['pais' => 'USA', 'terminos' => 'Net 30'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    if (!csrfValido()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } else {
        $errores = $tiendaModel->validar($datos, true);
    }
    if (empty($errores)) {
        try {
            $tiendaModel->create($datos);
            flash('success', 'Tienda creada correctamente.');
            redirigir('index.php');
        } catch (PDOException $e) {
            $errores['general'] = 'No se pudo guardar la tienda.';
        }
    }
}

$pageTitle  = 'Nueva tienda';
$activePage = 'tiendas';
$esNuevo    = true;
require_once __DIR__ . '/../../includes/header.php';
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
        <li class="breadcrumb-item active">Nueva</li>
    </ol>
</nav>

<div class="card">
    <div class="card-header py-3"><i class="bi bi-plus-circle me-1"></i>Registrar tienda</div>
    <div class="card-body">
        <?php if (isset($errores['general'])): ?>
            <div class="alert alert-danger"><?= e($errores['general']) ?></div>
        <?php endif; ?>
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
