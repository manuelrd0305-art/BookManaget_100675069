<?php
$base_url = '../../';
$pagina_activa = 'ventas';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Ventas.php';

$db = (new Database())->getConnection();
$ventasModel = new Venta($db);

$errores = [];
$id_tienda = '';
$num_orden = '';
$fecha = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_tienda = trim((string) ($_POST['id_tienda'] ?? ''));
    $num_orden = trim((string) ($_POST['num_orden'] ?? ''));
    $fecha = trim((string) ($_POST['fecha'] ?? ''));

    // Validaciones básicas
    if ($id_tienda === '') {
        $errores[] = 'El ID de la tienda es obligatorio.';
    }
    if ($num_orden === '') {
        $errores[] = 'El número de orden es obligatorio.';
    }
    if ($fecha === '') {
        $errores[] = 'La fecha es obligatoria.';
    }

    if (empty($errores)) {
        $ventaModel->id_tienda = $id_tienda;
        $ventaModel->num_orden = $num_orden;
        $ventaModel->fecha = $fecha;

        if ($ventaModel->crear()) {
            header('Location: index.php?msg=creado');
            exit();
        } else {
            $errores[] = 'Ocurrió un error al registrar la venta.';
        }
    }
}

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Registrar Nueva Venta</h1>
<ol class="breadcrumb mb-4">    
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item"><a href="index.php">Ventas</a></li>
    <li class="breadcrumb-item active">Registrar Nueva Venta</li>
</ol>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-plus me-1"></i>
        Registrar Nueva Venta
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="id_tienda" class="form-label">ID de la Tienda</label>
                <input type="text" class="form-control" id="id_tienda" name="id_tienda" value="<?= htmlspecialchars($id_tienda) ?>" required>
            </div>
            <div class="mb-3">
                <label for="num_orden" class="form-label">Número de Orden</label>
                <input type="text" class="form-control" id="num_orden" name="num_orden" value="<?= htmlspecialchars($num_orden) ?>" required>
            </div>
            <div class="mb-3">
                <label for="fecha" class="form-label">Fecha</label>
                <input type="date" class="form-control" id="fecha" name="fecha" value="<?= htmlspecialchars($fecha) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Registrar Venta</button>
        </form>
    </div>
</div>

<?php include $base_url . 'include/footer.php'; ?>
