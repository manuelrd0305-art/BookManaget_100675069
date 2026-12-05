<?php
$base_url = '../../';
$pagina_activa = 'titulos';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$errores = [];
$registro = null;

$accion = (string) ($_POST['accion'] ?? '');
$id = isset($_GET['id']) ? trim((string) $_GET['id']) : trim((string) ($_POST['id'] ?? ''));

$titulo = '';
$tipo = '';
$id_pub = '';
$precio = '';
$avance = '';
$total_ventas = '';
$notas = '';
$fecha_pub = '';
$contrato = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'buscar') {
    if ($id === '') {
        $errores[] = 'Debes ingresar el ID del título para buscarlo.';
    } else {
        $registro = $tituloModel->leerPorId($id);
        if (!$registro) {
            $errores[] = "No se encontró ningún título con el ID \"{$id}\".";
            $id = '';
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'actualizar') {
    if ($id === '') {
        $errores[] = 'Falta el ID del título a actualizar.';
    } else {
        $registro = $tituloModel->leerPorId($id);
        if (!$registro) {
            $errores[] = "No se encontró ningún título con el ID \"{$id}\".";
        }
    }

    $titulo = trim((string) ($_POST['titulo'] ?? ''));
    $tipo = trim((string) ($_POST['tipo'] ?? ''));
    $id_pub = trim((string) ($_POST['id_pub'] ?? ''));
    $precio = trim((string) ($_POST['precio'] ?? ''));
    $avance = trim((string) ($_POST['avance'] ?? ''));
    $total_ventas = trim((string) ($_POST['total_ventas'] ?? ''));
    $notas = trim((string) ($_POST['notas'] ?? ''));
    $fecha_pub = trim((string) ($_POST['fecha_pub'] ?? ''));
    $contrato = trim((string) ($_POST['contrato'] ?? ''));

    if ($titulo === '') {
        $errores[] = 'El título es obligatorio.';
    }
    if ($tipo === '') {
        $errores[] = 'El tipo es obligatorio.';
    }
    if ($precio !== '' && !is_numeric($precio)) {
        $errores[] = 'El precio debe ser un valor numérico válido.';
    }
    if ($avance !== '' && !is_numeric($avance)) {
        $errores[] = 'El avance debe ser un valor numérico válido.';
    }
    if ($total_ventas !== '' && filter_var($total_ventas, FILTER_VALIDATE_INT) === false) {
        $errores[] = 'El total de ventas debe ser un número entero.';
    }
    if ($fecha_pub === '') {
        $errores[] = 'La fecha de publicación es obligatoria.';
    }
    if ($contrato === '') {
        $errores[] = 'El contrato es obligatorio.';
    }

    if (empty($errores) && $registro) {
        // Convertir formato datetime-local (YYYY-MM-DDTHH:MM) a MySQL datetime (YYYY-MM-DD HH:MM:SS)
        $fechaMysql = str_replace('T', ' ', $fecha_pub);
        if (strlen($fechaMysql) === 16) {
            $fechaMysql .= ':00';
        }

        $tituloModel->id_titulo = $id;
        $tituloModel->titulo = $titulo;
        $tituloModel->tipo = $tipo;
        $tituloModel->id_pub = $id_pub;
        $tituloModel->precio = $precio !== '' ? (float) $precio : null;
        $tituloModel->avance = $avance !== '' ? (float) $avance : null;
        $tituloModel->total_ventas = $total_ventas !== '' ? (int) $total_ventas : null;
        $tituloModel->notas = $notas;
        $tituloModel->fecha_pub = $fechaMysql;
        $tituloModel->contrato = $contrato;

        if ($tituloModel->actualizar()) {
            header('Location: index.php?msg=actualizado');
            exit;
        }
        $errores[] = 'No se pudo actualizar el título en la base de datos.';
    }
} elseif ($id !== '') {
    $registro = $tituloModel->leerPorId($id);
    if (!$registro) {
        $errores[] = "No se encontró ningún título con el ID \"{$id}\". Puedes buscar otro abajo.";
        $id = '';
    }
}

// Cargar datos actuales del registro si no venimos de un POST de actualización con errores
if ($registro && ($_SERVER['REQUEST_METHOD'] !== 'POST' || $accion !== 'actualizar')) {
    $id = (string) ($registro['id_titulo'] ?? $id);
    $titulo = (string) ($registro['titulo'] ?? '');
    $tipo = (string) ($registro['tipo'] ?? '');
    $id_pub = (string) ($registro['id_pub'] ?? '');
    $precio = $registro['precio'] !== null ? (string) $registro['precio'] : '';
    $avance = $registro['avance'] !== null ? (string) $registro['avance'] : '';
    $total_ventas = $registro['total_ventas'] !== null ? (string) $registro['total_ventas'] : '';
    $notas = (string) ($registro['notas'] ?? '');
    $contrato = (string) ($registro['contrato'] ?? '');

    $fechaRaw = (string) ($registro['fecha_pub'] ?? '');
    $fecha_pub = $fechaRaw !== '' ? date('Y-m-d\TH:i', strtotime($fechaRaw)) : '';
}

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Editar Título</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
    <li class="breadcrumb-item active">Editar Título</li>
</ol>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Paso 1: Buscar título por ID -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-search me-1"></i>
            Buscar título por ID
        </div>
        <a href="index.php" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Volver al listado
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="editar.php" class="row g-3 align-items-end">
            <input type="hidden" name="accion" value="buscar">
            <div class="col-md-4">
                <label for="buscar_id" class="form-label">ID del título <span class="text-danger">*</span></label>
                <input type="text" maxlength="6" class="form-control" id="buscar_id" name="id"
                       value="<?= htmlspecialchars($id) ?>" placeholder="Ej. PC1035" required>
            </div>
            <div class="col-md-8">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Buscar Título
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Paso 2: Formulario de edición cuando existe el registro -->
<?php if ($registro): ?>
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Editar Título #<?= htmlspecialchars($id) ?>
        </div>
        <div class="card-body">
            <form method="POST" action="editar.php?id=<?= urlencode($id) ?>">
                <input type="hidden" name="accion" value="actualizar">
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="id_titulo" class="form-label">ID Título</label>
                        <input type="text" class="form-control" id="id_titulo" value="<?= htmlspecialchars($id) ?>" disabled>
                    </div>
                    <div class="col-md-8">
                        <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" maxlength="80" class="form-control" id="titulo" name="titulo"
                               value="<?= htmlspecialchars($titulo) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                        <input type="text" maxlength="12" class="form-control" id="tipo" name="tipo"
                               value="<?= htmlspecialchars($tipo) ?>" placeholder="Ej. business" required>
                    </div>
                    <div class="col-md-4">
                        <label for="id_pub" class="form-label">ID Publicación</label>
                        <input type="text" maxlength="4" class="form-control" id="id_pub" name="id_pub"
                               value="<?= htmlspecialchars($id_pub) ?>" placeholder="Ej. 1389">
                    </div>
                    <div class="col-md-4">
                        <label for="contrato" class="form-label">Contrato <span class="text-danger">*</span></label>
                        <input type="text" maxlength="1" class="form-control" id="contrato" name="contrato"
                               value="<?= htmlspecialchars($contrato) ?>" placeholder="Ej. 1" required>
                    </div>
                    <div class="col-md-4">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="precio" name="precio"
                               value="<?= htmlspecialchars($precio) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="avance" class="form-label">Avance</label>
                        <input type="number" step="0.01" class="form-control" id="avance" name="avance"
                               value="<?= htmlspecialchars($avance) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="total_ventas" class="form-label">Total ventas</label>
                        <input type="number" step="1" class="form-control" id="total_ventas" name="total_ventas"
                               value="<?= htmlspecialchars($total_ventas) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="fecha_pub" class="form-label">Fecha de publicación <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="fecha_pub" name="fecha_pub"
                               value="<?= htmlspecialchars($fecha_pub) ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="notas" class="form-label">Notas</label>
                        <textarea maxlength="200" class="form-control" id="notas" name="notas" rows="3"><?= htmlspecialchars($notas) ?></textarea>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Actualizar Título</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include $base_url . 'include/footer.php'; ?>