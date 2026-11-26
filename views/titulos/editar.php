<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel  = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();

$id     = (string)($_GET['id'] ?? '');
$titulo = $tituloModel->getById($id);
if ($titulo === null) {
    flash('warning', 'El título solicitado no existe.');
    redirigir('index.php');
}

$datos   = $titulo;   // Formulario precargado
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = array_merge($_POST, ['id_titulo' => $id]);
    if (!csrfValido()) {
        $errores['general'] = 'La sesión expiró. Vuelve a enviar el formulario.';
    } else {
        $errores = $tituloModel->validar($datos, false);
    }
    if (empty($errores)) {
        try {
            $tituloModel->update($id, $datos);
            flash('success', 'Título actualizado correctamente.');
            redirigir('index.php');
        } catch (PDOException $e) {
            $errores['general'] = 'No se pudo actualizar el título.';
        }
    }
}

$pageTitle  = 'Editar título';
$activePage = 'titulos';
$esNuevo    = false;
require_once __DIR__ . '/../../includes/header.php';
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
        <li class="breadcrumb-item active">Editar <?= e($id) ?></li>
    </ol>
</nav>

<div class="card">
    <div class="card-header py-3"><i class="bi bi-pencil-square me-1"></i>Editar: <?= e($titulo['titulo']) ?></div>
    <div class="card-body">
        <?php if (isset($errores['general'])): ?>
            <div class="alert alert-danger"><?= e($errores['general']) ?></div>
        <?php endif; ?>
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
