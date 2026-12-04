<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas = $tiendaModel->contar();
$stats        = $tituloModel->estadisticas();
$recientes    = $tituloModel->recientes(5);

$pageTitle  = 'Inicio';
$activePage = 'inicio';
require_once __DIR__ . '/includes/header.php';

$tarjetas = [
    ['Tiendas',         number_format($totalTiendas),            'bi-shop',            '#4e73df'],
    ['Títulos',         number_format((int)$stats['total']),     'bi-book',            '#1cc88a'],
    ['Editoriales',     number_format($stats['publicadores']),   'bi-building',        '#36b9cc'],
    ['Precio promedio', dinero($stats['precio_promedio']),       'bi-currency-dollar', '#f6c23e'],
];
?>
<div class="mb-4">
    <h2 class="h4 mb-0 text-gray-800">Panel de control</h2>
    <small class="text-muted">Resumen del inventario y la red de distribución</small>
</div>

<div class="row g-4 mb-4">
    <?php foreach ($tarjetas as [$label, $valor, $icono, $color]): ?>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100" style="--accent: <?= $color ?>">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="stat-label mb-1"><?= e($label) ?></div>
                        <div class="stat-value"><?= e($valor) ?></div>
                    </div>
                    <i class="bi <?= $icono ?> stat-icon"></i>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-1"></i>Publicaciones más recientes</span>
                <a href="<?= BASE_URL ?>views/titulos/index.php" class="small">Ver todos</a>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                    <tr><th class="ps-3">Título</th><th>Editorial</th><th class="text-end">Precio</th><th class="pe-3">Fecha</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($recientes)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">Sin datos.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($recientes as $r): ?>
                        <tr>
                            <td class="ps-3 fw-semibold"><?= e($r['titulo']) ?></td>
                            <td><?= e($r['nombre_pub'] ?? '—') ?></td>
                            <td class="text-end"><?= dinero($r['precio']) ?></td>
                            <td class="pe-3 text-nowrap"><?= $r['fecha_pub'] ? e(date('d/m/Y', strtotime($r['fecha_pub']))) : '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header py-3"><i class="bi bi-lightning-charge me-1"></i>Accesos rápidos</div>
            <div class="card-body d-grid gap-2">
                <a href="<?= BASE_URL ?>views/tiendas/crear.php" class="btn btn-outline-primary text-start">
                    <i class="bi bi-plus-circle me-2"></i>Registrar tienda
                </a>
                <a href="<?= BASE_URL ?>views/titulos/crear.php" class="btn btn-outline-success text-start">
                    <i class="bi bi-plus-circle me-2"></i>Registrar título
                </a>
                <a href="<?= BASE_URL ?>views/tiendas/index.php" class="btn btn-outline-secondary text-start">
                    <i class="bi bi-shop me-2"></i>Ver tiendas
                </a>
                <a href="<?= BASE_URL ?>views/titulos/index.php" class="btn btn-outline-secondary text-start">
                    <i class="bi bi-book me-2"></i>Ver títulos
                </a>
                <div class="mt-3 p-3 rounded bg-light small">
                    <strong>Ventas totales (todos los títulos):</strong><br>
                    <span class="fs-5 fw-bold text-success"><?= number_format((int)$stats['ventas']) ?></span> unidades
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
