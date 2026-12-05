<?php
require_once 'config/database.php';
require_once 'models/Tienda.php';
require_once 'models/Titulo.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$tiendas = $tiendaModel->leerTodos();
$totalTiendas = count($tiendas);
$titulos = $tituloModel->leerTodos();
$totalTitulos = count($titulos);

// Calcular valor total del catálogo
$valorInventario = array_sum(array_map(
    static fn(array $titulo): float => (float) ($titulo['precio'] ?? 0),
    $titulos
));

$base_url = '';
$pagina_activa = 'inicio';
include 'include/header.php';
?>

<h1 class="mt-4">Panel de Control</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Resumen General</li>
</ol>

<!-- Tarjetas de Resumen -->
<div class="row">
    <div class="col-xl-4 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50 text-uppercase">Tiendas Activas</div>
                    <div class="fs-3 fw-bold"><?= $totalTiendas ?></div>
                </div>
                <i class="fas fa-store fa-2x opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="views/tiendas/index.php">Ver todas las tiendas</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50 text-uppercase">Títulos en Catálogo</div>
                    <div class="fs-3 fw-bold"><?= $totalTitulos ?></div>
                </div>
                <i class="fas fa-book-open fa-2x opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="views/titulos/index.php">Ver todos los títulos</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50 text-uppercase">Valor Total Catálogo</div>
                    <div class="fs-3 fw-bold">$<?= number_format($valorInventario, 2) ?></div>
                </div>
                <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="views/titulos/crear.php">Agregar nuevo título</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla Resumen con DataTables de SB Admin -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-table me-1"></i>
            Catálogo General de Títulos
        </div>
        <a href="views/titulos/crear.php" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i> Nuevo Título
        </a>
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>ID Publicación</th>
                    <th>Precio</th>
                    <th>Avance</th>
                    <th>Ventas</th>
                    <th>Fecha publicación</th>
                    <th>Contrato</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($titulos as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) ($row['id_titulo'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['titulo'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['tipo'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['id_pub'] ?? '')) ?></td>
                        <td><?= $row['precio'] === null ? '-' : '$' . number_format((float) $row['precio'], 2) ?></td>
                        <td><?= $row['avance'] === null ? '-' : '$' . number_format((float) $row['avance'], 2) ?></td>
                        <td><?= $row['total_ventas'] === null ? '-' : number_format((int) $row['total_ventas']) ?></td>
                        <td><?= htmlspecialchars((string) ($row['fecha_pub'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['contrato'] ?? '')) ?></td>
                        <td>
                            <a href="views/titulos/editar.php?id=<?= urlencode((string) ($row['id_titulo'] ?? '')) ?>" class="btn btn-sm btn-warning" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="views/titulos/eliminar.php?id=<?= urlencode((string) ($row['id_titulo'] ?? '')) ?>" class="btn btn-sm btn-danger" title="Eliminar"
                               onclick="return confirm('¿Seguro que deseas eliminar este título?');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'include/footer.php'; ?>