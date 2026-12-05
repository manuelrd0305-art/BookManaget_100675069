<?php
declare(strict_types=1);

$base_url = '../../';
$pagina_activa = 'autores';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Autor.php';

$db = (new Database())->getConnection();
$autorModel = new Autor($db);

$autores = $autorModel->leerTodos();
$totalAutores = count($autores);

// Mensajes flash opcionales por URL (?msg=creado|actualizado|eliminado|error)
$msg = $_GET['msg'] ?? '';
$alertas = [
    'creado'      => ['tipo' => 'success', 'texto' => 'El autor se registró correctamente.'],
    'actualizado' => ['tipo' => 'success', 'texto' => 'El autor se actualizó correctamente.'],
    'eliminado'   => ['tipo' => 'success', 'texto' => 'El autor se eliminó correctamente.'],
    'error'       => ['tipo' => 'danger',  'texto' => 'Ocurrió un error al procesar la solicitud.'],
];

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Autores</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item active">Autores</li>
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
                    <div class="small text-white-50 text-uppercase">Autores Registrados</div>
                    <div class="fs-3 fw-bold"><?= $totalAutores ?></div>
                </div>
                <i class="fas fa-user fa-2x opacity-50"></i>
            </div>
            <div class="card-header d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="crear.php">Registrar nuevo autor</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Autores con DataTables de SB Admin -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-table me-1"></i>
            Listado de Autores
        </div>
        <a href="crear.php" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i> Nuevo Autor
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="datatablesSimple" class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Apellido</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>Código Postal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($autores as $autor): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) ($autor['id_autor'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($autor['apellido'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($autor['nombre'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($autor['telefono'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($autor['direccion'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($autor['ciudad'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($autor['estado'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($autor['pais'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($autor['cod_postal'] ?? '')) ?></td>
                            <td class="text-nowrap">
                                <a href="editar.php?id=<?= urlencode((string) ($autor['id_autor'] ?? '')) ?>" class="btn btn-sm btn-warning me-1">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <a href="eliminar.php?id=<?= urlencode((string) ($autor['id_autor'] ?? '')) ?>" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash-alt"></i> Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include $base_url . 'include/footer.php'; ?>