<?php
$base_url = '../../';
$pagina_activa = 'tiendas';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$tiendas = $tiendaModel->leerTodos();
$totalTiendas = count($tiendas);

// Mensajes flash opcionales por URL (?msg=creado|actualizado|eliminado|error)
$msg = $_GET['msg'] ?? '';
$alertas = [
    'creado'      => ['tipo' => 'success', 'texto' => 'La tienda se registró correctamente.'],
    'actualizado' => ['tipo' => 'success', 'texto' => 'La tienda se actualizó correctamente.'],
    'eliminado'   => ['tipo' => 'success', 'texto' => 'La tienda se eliminó correctamente.'],
    'error'       => ['tipo' => 'danger',  'texto' => 'Ocurrió un error al procesar la solicitud.'],
];

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Tiendas</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item active">Tiendas</li>
</ol>

<?php if (isset($alertas[$msg])): ?>
    <div class="alert alert-<?= $alertas[$msg]['tipo'] ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($alertas[$msg]['texto']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>

<!-- Tarjeta Resumen -->
<div class="row">
    <div class="col-xl-4 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50 text-uppercase">Tiendas Registradas</div>
                    <div class="fs-3 fw-bold"><?= $totalTiendas ?></div>
                </div>
                <i class="fas fa-store fa-2x opacity-50"></i>
            </div>
            <div class="card-header d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="crear.php">Registrar nueva tienda</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Tiendas con DataTables de SB Admin -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-store me-1"></i>
            Listado de Tiendas
        </div>
        <a href="crear.php" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i> Nueva Tienda
        </a>
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th>Código postal</th>
                    <th>Términos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tiendas as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) ($row['id_tienda'] ?? '')) ?></td>
                        <td><strong><?= htmlspecialchars((string) ($row['nombre_tienda'] ?? '')) ?></strong></td>
                        <td><?= htmlspecialchars((string) ($row['direcc_tienda'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['ciudad'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['estado'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['pais'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['cod_postal'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['terminos'] ?? '')) ?></td>
                        <td>
                            <a href="editar.php?id=<?= urlencode((string) ($row['id_tienda'] ?? '')) ?>" class="btn btn-sm btn-warning" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="eliminar.php?id=<?= urlencode((string) ($row['id_tienda'] ?? '')) ?>" class="btn btn-sm btn-danger" title="Eliminar"
                               onclick="return confirm('¿Seguro que deseas eliminar esta tienda?');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include $base_url . 'include/footer.php'; ?>