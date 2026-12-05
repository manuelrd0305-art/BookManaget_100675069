<?php
$base_url = '../../';
$pagina_activa = 'ventas';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Ventas.php';

$db = (new Database())->getConnection();
$ventasModel = new Venta($db);


$errores = [];
$registro = null;
$detalles = [];

// Obtener num_orden desde GET (enlace de la tabla) o desde POST (buscar / confirmar)
$numOrden = isset($_GET['orden'])
    ? trim((string) $_GET['orden'])
    : trim((string) ($_POST['num_orden'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? 'buscar';

    if ($numOrden === '') {
        $errores[] = 'Debes ingresar el número de orden de la venta.';
    } else {
        $registro = $ventaModel->leerPorOrden($numOrden);

        if (!$registro) {
            $errores[] = "No se encontró ninguna venta con el número de orden #{$numOrden}.";
        } elseif ($accion === 'confirmar') {
            $tiendaBorrar = (string) ($registro['id_tienda'] ?? '');
            if ($ventaModel->eliminar((string) $registro['num_orden'], $tiendaBorrar)) {
                header('Location: index.php?msg=eliminado');
                exit;
            }
            $errores[] = 'No se pudo eliminar la venta en la base de datos.';
        } else {
            if (method_exists($ventaModel, 'leerDetallePorOrden')) {
                $detalles = $ventaModel->leerDetallePorOrden(
                    (string) $registro['num_orden'],
                    (string) $registro['id_tienda']
                );
            }
        }
    }
} elseif ($numOrden !== '') {
    $registro = $ventaModel->leerPorOrden($numOrden);
    if (!$registro) {
        $errores[] = "No se encontró ninguna venta con el número de orden #{$numOrden}. Puedes buscar otro abajo.";
        $numOrden = '';
    } elseif (method_exists($ventaModel, 'leerDetallePorOrden')) {
        $detalles = $ventaModel->leerDetallePorOrden(
            (string) $registro['num_orden'],
            (string) $registro['id_tienda']
        );
    }
}

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Eliminar Venta</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item"><a href="index.php">Ventas</a></li>
    <li class="breadcrumb-item active">Eliminar Venta</li>
</ol>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>

<!-- Paso 1: Buscar venta por número de orden -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-search me-1"></i>
            Buscar venta por número de orden
        </div>
        <a href="index.php" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Volver al listado
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="eliminar.php" class="row g-3 align-items-end">
            <input type="hidden" name="accion" value="buscar">
            <div class="col-md-4">
                <label for="num_orden" class="form-label">Número de orden <span class="text-danger">*</span></label>
                <input type="text" maxlength="18" class="form-control" id="num_orden" name="num_orden"
                       value="<?= htmlspecialchars($numOrden) ?>" placeholder="Ej. 6871" required>
            </div>
            <div class="col-md-8">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Buscar Venta
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Paso 2: Confirmación si se encontró el registro -->
<?php if ($registro): ?>
    <div class="card border-danger mb-4">
        <div class="card-header bg-danger text-white">
            <i class="fas fa-exclamation-triangle me-1"></i>
            Confirmar Eliminación de la Venta #<?= htmlspecialchars((string) $registro['num_orden']) ?>
        </div>
        <div class="card-body">
            <div class="alert alert-warning" role="alert">
                ¿Deseas eliminar esta venta de forma permanente? Esta acción no se puede deshacer.
            </div>

            <dl class="row mb-4">
                <dt class="col-sm-3">Número de orden:</dt>
                <dd class="col-sm-9"><strong><?= htmlspecialchars((string) $registro['num_orden']) ?></strong></dd>

                <dt class="col-sm-3">ID de tienda:</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) ($registro['id_tienda'] ?? '')) ?></dd>

                <dt class="col-sm-3">Fecha:</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) ($registro['fecha'] ?? '')) ?></dd>
            </dl>

            <?php if (!empty($detalles)): ?>
                <h6 class="mb-2">Ítems asociados en detalle de venta:</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>ID Título</th>
                                <th>Título</th>
                                <th>Cantidad</th>
                                <th>Descuento (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detalles as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars((string) ($item['id_titulo'] ?? '')) ?></td>
                                    <td><?= htmlspecialchars((string) ($item['titulo'] ?? '')) ?></td>
                                    <td><?= (int) ($item['cantidad'] ?? 0) ?></td>
                                    <td><?= htmlspecialchars((string) ($item['descuento'] ?? '0')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <form method="POST" action="eliminar.php" class="d-flex gap-2">
                <input type="hidden" name="accion" value="confirmar">
                <input type="hidden" name="num_orden" value="<?= htmlspecialchars((string) $registro['num_orden']) ?>">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash me-1"></i> Sí, deseo eliminar
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> Cancelar
                </a>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include $base_url . 'include/footer.php'; ?>