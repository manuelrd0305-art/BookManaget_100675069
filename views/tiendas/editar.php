<?php
declare(strict_types=1);

$base_url = '../../';
$pagina_activa = 'tiendas';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$errores = [];
$registro = null;

$accion = (string) ($_POST['accion'] ?? '');
$id = isset($_GET['id'])
    ? trim((string) $_GET['id'])
    : trim((string) ($_POST['id'] ?? ''));

$nombre_tienda = '';
$direcc_tienda = '';
$ciudad = '';
$estado = '';
$pais = '';
$cod_postal = '';
$terminos = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'buscar') {
    if ($id === '') {
        $errores[] = 'Debes ingresar el ID de la tienda para buscarla.';
    } else {
        $registro = $tiendaModel->leerPorId($id);
        if (!$registro) {
            $errores[] = "No se encontró ninguna tienda con el ID \"{$id}\".";
            $id = '';
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'actualizar') {
    if ($id === '') {
        $errores[] = 'Falta el ID de la tienda a actualizar.';
    } else {
        $registro = $tiendaModel->leerPorId($id);
        if (!$registro) {
            $errores[] = "No se encontró ninguna tienda con el ID \"{$id}\".";
        }
    }

    $nombre_tienda = trim((string) ($_POST['nombre_tienda'] ?? ''));
    $direcc_tienda = trim((string) ($_POST['direcc_tienda'] ?? ''));
    $ciudad = trim((string) ($_POST['ciudad'] ?? ''));
    $estado = trim((string) ($_POST['estado'] ?? ''));
    $pais = trim((string) ($_POST['pais'] ?? ''));
    $cod_postal = trim((string) ($_POST['cod_postal'] ?? ''));
    $terminos = trim((string) ($_POST['terminos'] ?? ''));

    if ($nombre_tienda === '') {
        $errores[] = 'El nombre es obligatorio.';
    }
    if ($direcc_tienda === '') {
        $errores[] = 'La dirección es obligatoria.';
    }
    if ($ciudad === '') {
        $errores[] = 'La ciudad es obligatoria.';
    }
    if ($estado === '') {
        $errores[] = 'El estado es obligatorio.';
    }
    if ($pais === '') {
        $errores[] = 'El país es obligatorio.';
    }
    if ($cod_postal === '') {
        $errores[] = 'El código postal es obligatorio.';
    }

    if (empty($errores) && $registro) {
        $tiendaModel->id_tienda = $id;
        $tiendaModel->nombre_tienda = $nombre_tienda;
        $tiendaModel->direcc_tienda = $direcc_tienda;
        $tiendaModel->ciudad = $ciudad;
        $tiendaModel->estado = $estado;
        $tiendaModel->pais = $pais;
        $tiendaModel->cod_postal = $cod_postal;
        $tiendaModel->terminos = $terminos;

        if ($tiendaModel->actualizar()) {
            header('Location: index.php?msg=actualizado');
            exit;
        }
        $errores[] = 'No se pudo actualizar la tienda en la base de datos.';
    }
} elseif ($id !== '') {
    $registro = $tiendaModel->leerPorId($id);
    if (!$registro) {
        $errores[] = "No se encontró ninguna tienda con el ID \"{$id}\". Puedes buscar otra abajo.";
        $id = '';
    }
}

// Cargar datos actuales del registro si no venimos de un POST de actualización con errores
if ($registro && ($_SERVER['REQUEST_METHOD'] !== 'POST' || $accion !== 'actualizar')) {
    $id = (string) ($registro['id_tienda'] ?? $id);
    $nombre_tienda = (string) ($registro['nombre_tienda'] ?? '');
    $direcc_tienda = (string) ($registro['direcc_tienda'] ?? '');
    $ciudad = (string) ($registro['ciudad'] ?? '');
    $estado = (string) ($registro['estado'] ?? '');
    $pais = (string) ($registro['pais'] ?? '');
    $cod_postal = (string) ($registro['cod_postal'] ?? '');
    $terminos = (string) ($registro['terminos'] ?? '');
}

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Editar Tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Editar Tienda</li>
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

<!-- Paso 1: Buscar tienda por ID -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-search me-1"></i>
            Buscar tienda por ID
        </div>
        <a href="index.php" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Volver al listado
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="editar.php" class="row g-3 align-items-end">
            <input type="hidden" name="accion" value="buscar">
            <div class="col-md-4">
                <label for="buscar_id" class="form-label">ID de la tienda <span class="text-danger">*</span></label>
                <input type="text" maxlength="4" class="form-control" id="buscar_id" name="id"
                       value="<?= htmlspecialchars($id) ?>" placeholder="Ej. 7066" required>
            </div>
            <div class="col-md-8">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Buscar Tienda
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
            Editar Tienda #<?= htmlspecialchars($id) ?>
        </div>
        <div class="card-body">
            <form method="POST" action="editar.php?id=<?= urlencode($id) ?>">
                <input type="hidden" name="accion" value="actualizar">
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="id_tienda" class="form-label">ID</label>
                        <input type="text" class="form-control" id="id_tienda" value="<?= htmlspecialchars($id) ?>" disabled>
                    </div>
                    <div class="col-md-8">
                        <label for="nombre_tienda" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" maxlength="40" class="form-control" id="nombre_tienda" name="nombre_tienda"
                               value="<?= htmlspecialchars($nombre_tienda) ?>" required>
                    </div>
                    <div class="col-md-8">
                        <label for="direcc_tienda" class="form-label">Dirección <span class="text-danger">*</span></label>
                        <input type="text" maxlength="40" class="form-control" id="direcc_tienda" name="direcc_tienda"
                               value="<?= htmlspecialchars($direcc_tienda) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="ciudad" class="form-label">Ciudad <span class="text-danger">*</span></label>
                        <input type="text" maxlength="15" class="form-control" id="ciudad" name="ciudad"
                               value="<?= htmlspecialchars($ciudad) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                        <input type="text" maxlength="2" class="form-control" id="estado" name="estado"
                               value="<?= htmlspecialchars($estado) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="pais" class="form-label">País <span class="text-danger">*</span></label>
                        <input type="text" maxlength="3" class="form-control" id="pais" name="pais"
                               value="<?= htmlspecialchars($pais) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="cod_postal" class="form-label">Código postal <span class="text-danger">*</span></label>
                        <input type="text" maxlength="5" class="form-control" id="cod_postal" name="cod_postal"
                               value="<?= htmlspecialchars($cod_postal) ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="terminos" class="form-label">Términos</label>
                        <textarea maxlength="6" class="form-control" id="terminos" name="terminos" rows="2"><?= htmlspecialchars($terminos) ?></textarea>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Actualizar Tienda</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include $base_url . 'include/footer.php'; ?>