<?php
$base_url = '../../';
$pagina_activa = 'titulos';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$errores = [];
$id_titulo = '';
$titulo = '';
$tipo = '';
$id_pub = '';
$precio = '';
$avance = '';
$total_ventas = '';
$notas = '';
$fecha_pub = '';
$contrato = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_titulo = trim((string) ($_POST['id_titulo'] ?? ''));
    $titulo = trim((string) ($_POST['titulo'] ?? ''));
    $tipo = trim((string) ($_POST['tipo'] ?? ''));
    $id_pub = trim((string) ($_POST['id_pub'] ?? ''));
    $precio = trim((string) ($_POST['precio'] ?? ''));
    $avance = trim((string) ($_POST['avance'] ?? ''));
    $notas = trim((string) ($_POST['notas'] ?? ''));
    $total_ventas = trim((string) ($_POST['total_ventas'] ?? ''));
    $fecha_pub = trim((string) ($_POST['fecha_pub'] ?? ''));
    $contrato = trim((string) ($_POST['contrato'] ?? ''));

    $precioVal = $precio === '' ? null : filter_var($precio, FILTER_VALIDATE_FLOAT);
    $avanceVal = $avance === '' ? null : filter_var($avance, FILTER_VALIDATE_FLOAT);
    $ventasVal = $total_ventas === '' ? null : filter_var($total_ventas, FILTER_VALIDATE_INT);

    if ($id_titulo === '') {
        $errores[] = 'El ID del título es obligatorio.';
    }
    if ($titulo === '') {
        $errores[] = 'El título es obligatorio.';
    }
    if ($tipo === '') {
        $errores[] = 'El tipo es obligatorio.';
    }
    if ($id_pub === '') {
        $errores[] = 'El ID de publicación es obligatorio.';
    }
    if ($precio !== '' && ($precioVal === false || $precioVal < 0)) {
        $errores[] = 'El precio debe ser un número válido mayor o igual a cero.';
    }
    if ($avance !== '' && ($avanceVal === false || $avanceVal < 0)) {
        $errores[] = 'El avance debe ser un número válido mayor o igual a cero.';
    }
    if ($total_ventas !== '' && ($ventasVal === false || $ventasVal < 0)) {
        $errores[] = 'Las ventas totales deben ser un número entero mayor o igual a cero.';
    }

    if (empty($errores)) {
        $tituloModel->id_titulo = $id_titulo;
        $tituloModel->titulo = $titulo;
        $tituloModel->tipo = $tipo;
        $tituloModel->id_pub = $id_pub;
        $tituloModel->precio = $precioVal === false ? null : $precioVal;
        $tituloModel->avance = $avanceVal === false ? null : $avanceVal;
        $tituloModel->total_ventas = $ventasVal === false ? null : $ventasVal;
        $tituloModel->notas = $notas;
        $tituloModel->fecha_pub = $fecha_pub;
        $tituloModel->contrato = $contrato;

        if ($tituloModel->crear()) {
            header('Location: index.php?msg=creado');
            exit;
        } else {
            $errores[] = 'No se pudo guardar el título en la base de datos.';
        }
    }
}

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Nuevo Título</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
    <li class="breadcrumb-item active">Crear Título</li>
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

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-book me-1"></i>
            Formulario de Nuevo Título
        </div>
        <a href="index.php" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Volver al listado de títulos
        </a>
    </div>

    <div class="card-body">
        <form method="POST" action="crear.php" novalidate>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="id_titulo" class="form-label">ID <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="id_titulo" name="id_titulo"
                           maxlength="6" required value="<?= htmlspecialchars($id_titulo) ?>">
                </div>
                <div class="col-md-5">
                    <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="titulo" name="titulo"
                           maxlength="80" required value="<?= htmlspecialchars($titulo) ?>">
                </div>
                <div class="col-md-3">
                    <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="tipo" name="tipo"
                           maxlength="12" required value="<?= htmlspecialchars($tipo) ?>">
                </div>
                <div class="col-md-4">
                    <label for="id_pub" class="form-label">ID Publicación <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="id_pub" name="id_pub"
                           maxlength="4" required value="<?= htmlspecialchars($id_pub) ?>">
                </div>
                <div class="col-md-4">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio"
                           value="<?= htmlspecialchars($precio) ?>">
                </div>
                <div class="col-md-4">
                    <label for="avance" class="form-label">Avance</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="avance" name="avance"
                           value="<?= htmlspecialchars($avance) ?>">
                </div>
                <div class="col-md-4">
                    <label for="total_ventas" class="form-label">Ventas totales</label>
                    <input type="number" min="0" step="1" class="form-control" id="total_ventas" name="total_ventas"
                           value="<?= htmlspecialchars($total_ventas) ?>">
                </div>,
                <div class="col-md-4">
                    <label for="notas" class="form-label">Notas</label>
                    <input type="text" class="form-control" id="notas" name="notas"
                           maxlength="255" value="<?= htmlspecialchars($notas) ?>">
                </div>
                <div class="col-md-4">
                    <label for="fecha_pub" class="form-label">Fecha de publicación</label>
                    <input type="date" class="form-control" id="fecha_pub" name="fecha_pub"
                           value="<?= htmlspecialchars($fecha_pub) ?>">
                </div>
                <div class="col-md-4">
                    <label for="contrato" class="form-label">Contrato</label>
                    <input type="text" class="form-control" id="contrato" name="contrato"
                           maxlength="1" value="<?= htmlspecialchars($contrato) ?>">
                </div>
                <div class="col-12">
                    <label for="notas" class="form-label">Notas</label>
                    <textarea class="form-control" id="notas" name="notas" rows="3"><?= htmlspecialchars($notas) ?></textarea>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Guardar Título
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include $base_url . 'include/footer.php'; ?>