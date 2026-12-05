<?php 
$base_url = '../../';
$pagina_activa = 'ventas';
    
require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Ventas.php';

$db = (new Database())->getConnection();
$ventasModel = new Venta($db);

$ventas = $ventasModel->leerTodos();
$totalVentas = count($ventas);

$msg = $_GET['msg'] ?? '';
$alertas = [
    'creado'      => ['tipo' => 'success', 'texto' => 'La venta se registró correctamente.'],
    'actualizado' => ['tipo' => 'success', 'texto' => 'La venta se actualizó correctamente.'],
    'eliminado'   => ['tipo' => 'success', 'texto' => 'La venta se eliminó correctamente.'],
    'error'       => ['tipo' => 'danger',  'texto' => 'Ocurrió un error al procesar la solicitud.'],
];

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Ventas</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item active">Ventas</li>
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
                    <div class="small text-white-50 text-uppercase">Ventas Registradas</div>
                    <div class="fs-3 fw-bold"><?= $totalVentas ?></div>
                </div>
                <i class="fas fa-shopping-cart fa-2x opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="crear.php">Registrar nueva venta</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Ventas con DataTables de SB Admin -->
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Listado de Ventas
    </div>
    <div class="card-body">
        <table id="datatablesSimple" class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID Tienda</th>
                    <th>Nombre Tienda</th>
                    <th>Número de Orden</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $venta): ?>
                    <tr>
                        <td><?= htmlspecialchars($venta['id_tienda']) ?></td>
                        <td><?= htmlspecialchars($venta['nombre_tienda']) ?></td>
                        <td><?= htmlspecialchars($venta['num_orden']) ?></td>
                        <td><?= htmlspecialchars($venta['fecha']) ?></td>
                         <!-- Acciones: Editar y Eliminar -->
                        <td>
                            <a href="editar.php?id=<?= urlencode((string) ($row['id_titulo'] ?? '')) ?>" class="btn btn-sm btn-warning" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
<a href="eliminar.php?id=<?= urlencode((string) ($row['id_titulo'] ?? '')) ?>"
   class="btn btn-sm btn-danger"
   title="Eliminar"
   onclick="return confirm('¿Seguro que deseas eliminar este título?');">
    <i class="fas fa-trash"></i>
</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="card-footer d-flex align-items-center justify-content-between">
        <a href="crear.php" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i> Nueva Venta
        </a>
        <div class="small text-muted">Total de Ventas: <?= $totalVentas ?></div>
    </div>
</div>

<?php include $base_url . 'include/footer.php'; ?>
    