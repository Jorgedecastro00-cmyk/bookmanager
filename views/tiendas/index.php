<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$pageTitle  = 'Tiendas';
$activePage = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h2 class="h4 mb-0 text-gray-800">Red de distribución</h2>
        <small class="text-muted"><?= count($tiendas) ?> tienda(s) registradas</small>
    </div>
    <a href="crear.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nueva tienda</a>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <span><i class="bi bi-shop me-1"></i>Listado de tiendas</span>
        <input type="search" class="form-control form-control-sm w-auto" placeholder="Buscar…" data-filter="#tablaTiendas">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaTiendas">
                <thead class="table-light">
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th>C.P.</th>
                    <th>Términos</th>
                    <th class="text-end pe-3">Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($tiendas)): ?>
                    <tr><td colspan="9"class="text-center text-muted py-4">No hay tiendas registradas.</td></tr>
                <?php endif; ?>
                <?php foreach ($tiendas as $t): ?>
                    <tr>
                        <td class="ps-3"><span class="badge text-bg-light border"><?= e($t['id_tienda']) ?></span></td>
                        <td class="fw-semibold"><?= e($t['nombre_tienda']) ?></td>
                        <td><?= e($t['direcc_tienda']) ?></td>
                        <td><?= e($t['ciudad']) ?></td>
                        <td><?= e($t['estado']) ?></td>
                        <td><?= e($t['pais']) ?></td>
                        <td><?= e($t['cod_postal']) ?></td>
                        <td class="text-nowrap"><?= e($t['terminos']) ?></td>
                        <td class="text-end pe-3 text-nowrap">
                            <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
