<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$pageTitle  = 'Títulos';
$activePage = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h2 class="h4 mb-0 text-gray-800">Inventario de libros</h2>
        <small class="text-muted"><?= count($titulos) ?> título(s) en catálogo</small>
    </div>
    <a href="crear.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nuevo título</a>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <span><i class="bi bi-book me-1"></i>Listado de títulos</span>
        <input type="search" class="form-control form-control-sm w-auto" placeholder="Buscar…" data-filter="#tablaTitulos">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tablaTitulos">
                <thead class="table-light">
                <tr>
                    <th class="ps-3">ID</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Editorial</th>
                    <th class="text-end">Precio</th>
                    <th class="text-end">Ventas</th>
                    <th>Publicación</th>
                    <th class="text-end pe-3">Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($titulos)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No hay títulos registrados.</td></tr>
                <?php endif; ?>
                <?php foreach ($titulos as $t): ?>
                    <tr>
                        <td class="ps-3"><span class="badge text-bg-light border"><?= e($t['id_titulo']) ?></span></td>
                        <td class="fw-semibold"><?= e($t['titulo']) ?></td>
                        <td><span class="badge rounded-pill text-bg-primary bg-opacity-75"><?= e(Titulo::TIPOS[trim($t['tipo'])] ?? $t['tipo']) ?></span></td>
                        <td><?= e($t['nombre_pub'] ?? '—') ?></td>
                        <td class="text-end"><?= dinero($t['precio']) ?></td>
                        <td class="text-end"><?= $t['total_ventas'] === null ? '—' : number_format((int)$t['total_ventas']) ?></td>
                        <td class="text-nowrap"><?= $t['fecha_pub'] ? e(date('d/m/Y', strtotime($t['fecha_pub']))) : '—' ?></td>
                        <td class="text-end pe-3 text-nowrap">
                            <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-outline-danger" title="Eliminar">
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
