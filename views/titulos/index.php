<?php
$base_url = '../../';
$pagina_activa = 'titulos';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$titulos = $tituloModel->leerTodos();
$totalTitulos = count($titulos);

// Mensajes flash opcionales por URL (?msg=creado|actualizado|eliminado|error)
$msg = $_GET['msg'] ?? '';
$alertas = [
    'creado'      => ['tipo' => 'success', 'texto' => 'El título se registró correctamente.'],
    'actualizado' => ['tipo' => 'success', 'texto' => 'El título se actualizó correctamente.'],
    'eliminado'   => ['tipo' => 'success', 'texto' => 'El título se eliminó correctamente.'],
    'error'       => ['tipo' => 'danger',  'texto' => 'Ocurrió un error al procesar la solicitud.'],
];

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Títulos    </h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item active">Títulos</li>
</ol>

<?php if (isset($alertas[$msg])): ?>
    <div class="alert alert-<?= $alertas[$msg]['tipo'] ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($alertas[$msg]['texto']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; 
?>

<!-- Tarjeta Resumen -->
<div class="row">
    <div class="col-xl-4 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-white-50 text-uppercase">Títulos Registrados</div>
                    <div class="fs-3 fw-bold"><?= $totalTitulos ?></div>
                </div>
                <i class="fas fa-book fa-2x opacity-50"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="crear.php">Registrar nuevo título</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Títulos con DataTables de SB Admin -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-book me-1"></i>
            Listado de títulos
        </div>
        <a href="crear.php" class="btn btn-sm btn-primary">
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
                    <th>Notas</th>
                    <th>Fecha publicación</th>
                    <th>Contrato</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($titulos as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) ($row['id_titulo'] ?? '')) ?></td>
                        <td><strong><?= htmlspecialchars((string) ($row['titulo'] ?? '')) ?></strong></td>
                        <td><?= htmlspecialchars((string) ($row['tipo'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['id_pub'] ?? '')) ?></td>
                        <td><?= $row['precio'] === null ? '-' : '$' . number_format((float) $row['precio'], 2) ?></td>
                        <td><?= $row['avance'] === null ? '-' : '$' . number_format((float) $row['avance'], 2) ?></td>
                        <td><?= $row['total_ventas'] === null ? '-' : number_format((int) $row['total_ventas']) ?></td>
                        <td><?= htmlspecialchars((string) ($row['notas'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['fecha_pub'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($row['contrato'] ?? '')) ?></td>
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
</div>

<?php include $base_url . 'include/footer.php'; ?>  