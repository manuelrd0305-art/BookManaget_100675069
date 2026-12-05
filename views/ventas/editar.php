<?php
$base_url = '../../';
$pagina_activa = 'ventas';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Ventas.php';

$db = (new Database())->getConnection();
$ventasModel = new Venta($db);  

$errores = [];
$registro = null;

$accion = (string) ($_POST['accion'] ?? '');
$idGet = isset($_GET['id']) ? trim((string) $_GET['id']) : '';

$id_tienda = '';
$num_orden = '';
$fecha = '';
$num_orden_original = '';
$id_tienda_original = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num_orden = trim((string) ($_POST['num_orden'] ?? ''));

    if ($accion === 'buscar') {
        if ($num_orden === '') {
            $errores[] = 'Debes ingresar el número de orden de la venta.';
        } else {
            $registro = $ventasModel->leerPorOrden($num_orden);
            if (!$registro) {
                $errores[] = "No se encontró ninguna venta con el número de orden #{$num_orden}.";
            } else {
                $id_tienda = (string) ($registro['id_tienda'] ?? '');
                $num_orden = (string) ($registro['num_orden'] ?? '');
                $fecha = (string) ($registro['fecha'] ?? '');
                $num_orden_original = $num_orden;
                $id_tienda_original = $id_tienda;
            }
        }
    } elseif ($accion === 'actualizar') {
        $id_tienda = trim((string) ($_POST['id_tienda'] ?? ''));
        $fecha = trim((string) ($_POST['fecha'] ?? ''));
        $num_orden_original = trim((string) ($_POST['num_orden_original'] ?? $num_orden));
        $id_tienda_original = trim((string) ($_POST['id_tienda_original'] ?? $id_tienda));

        if ($id_tienda === '') {
            $errores[] = 'El ID de la tienda es obligatorio.';
        }
        if ($num_orden === '') {
            $errores[] = 'El número de orden es obligatorio.';
        }
        if ($fecha === '') {
            $errores[] = 'La fecha es obligatoria.';
        }

        $registro = $ventasModel->leerPorOrden($num_orden_original, $id_tienda_original);
        if (!$registro) {
            $errores[] = 'No se encontró el registro original de la venta para actualizar.';
        }

        if (empty($errores)) {
            $fechaMysql = str_replace('T', ' ', $fecha);
            if (strlen($fechaMysql) === 10) {
                $fechaMysql .= ' 00:00:00';
            } elseif (strlen($fechaMysql) === 16) {
                $fechaMysql .= ':00';
            }

            $ventasModel->id_tienda = $id_tienda;
            $ventasModel->num_orden = $num_orden;
            $ventasModel->fecha = $fechaMysql;

            if ($ventasModel->actualizar($num_orden_original, $id_tienda_original)) {
                header('Location: index.php?msg=actualizado');
                exit;
            }

            $errores[] = 'Ocurrió un error al actualizar la venta.';
        }
    }
} elseif ($idGet !== '') {
    $registro = $ventasModel->leerPorOrden($idGet);
    if ($registro) {
        $id_tienda = (string) ($registro['id_tienda'] ?? '');
        $num_orden = (string) ($registro['num_orden'] ?? '');
        $fecha = (string) ($registro['fecha'] ?? '');
        $num_orden_original = $num_orden;
        $id_tienda_original = $id_tienda;
    } else {
        $errores[] = "No se encontró ninguna venta con el número de orden #{$idGet}.";
    }
}

$fechaInput = '';
if ($fecha !== '') {
    $ts = strtotime($fecha);
    if ($ts !== false) {
        $fechaInput = date('Y-m-d\TH:i', $ts);
    }
}

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Editar Venta</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item"><a href="index.php">Ventas</a></li>
    <li class="breadcrumb-item active">Editar Venta</li>
</ol>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Paso 1: Buscar venta por número de orden -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-search me-1"></i>
            Buscar Venta por Número de Orden
        </div>
        <a href="index.php" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Volver al listado
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="editar.php">
            <input type="hidden" name="accion" value="buscar">
            <div class="mb-3">
                <label for="buscar_orden" class="form-label">Número de Orden</label>
                <input type="text" maxlength="18" class="form-control" id="buscar_orden" name="num_orden"
                       value="<?= htmlspecialchars($num_orden) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
        </form>
    </div>
</div>

<!-- Paso 2: Editar la venta si se encontró el registro -->
<?php if ($registro): ?>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Editar Venta
        </div>
        <div class="card-body">
            <form method="POST" action="editar.php">
                <input type="hidden" name="accion" value="actualizar">
                <input type="hidden" name="num_orden_original" value="<?= htmlspecialchars($num_orden_original) ?>">
                <input type="hidden" name="id_tienda_original" value="<?= htmlspecialchars($id_tienda_original) ?>">

                <div class="mb-3">
                    <label for="id_tienda" class="form-label">ID de la Tienda</label>
                    <input type="text" maxlength="4" class="form-control" id="id_tienda" name="id_tienda"
                           value="<?= htmlspecialchars($id_tienda) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="num_orden" class="form-label">Número de Orden</label>
                    <input type="text" maxlength="18" class="form-control" id="num_orden" name="num_orden"
                           value="<?= htmlspecialchars($num_orden) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="datetime-local" class="form-control" id="fecha" name="fecha"
                           value="<?= htmlspecialchars($fechaInput) ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Venta</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include $base_url . 'include/footer.php'; ?>