<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel  = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

$datos   = ['tipo' => 'UNDECIDED', 'fecha_pub' => date('Y-m-d'), 'contrato' => '1'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    if (!csrfValido()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } else {
        $errores = $tituloModel->validar($datos, true);
    }
    if (empty($errores)) {
        try {
            $tituloModel->create($datos);
            flash('success', 'Título creado correctamente.');
            redirigir('index.php');
        } catch (PDOException $e) {
            $errores['general'] = 'No se pudo guardar el título.';
        }
    }
}

$pageTitle  = 'Nuevo título';
$activePage = 'titulos';
$esNuevo    = true;
require_once __DIR__ . '/../../includes/header.php';
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
        <li class="breadcrumb-item active">Nuevo</li>
    </ol>
</nav>

<div class="card">
    <div class="card-header py-3"><i class="bi bi-plus-circle me-1"></i>Registrar título</div>
    <div class="card-body">
        <?php if (isset($errores['general'])): ?>
            <div class="alert alert-danger"><?= e($errores['general']) ?></div>
        <?php endif; ?>
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
