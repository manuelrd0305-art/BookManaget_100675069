<?php
declare(strict_types=1);

$base_url = '../../';
$pagina_activa = 'autores';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Autor.php';

$db = (new Database())->getConnection();
$autorModel = new Autor($db);

$errores = [];
$registro = null;

$accion = (string) ($_POST['accion'] ?? '');
$id_autor = isset($_GET['id'])
    ? trim((string) $_GET['id'])
    : trim((string) ($_POST['id'] ?? ''));

$apellido = '';
$nombre = '';
$telefono = '';
$direccion = '';
$ciudad = '';
$estado = '';
$pais = '';
$cod_postal = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'buscar') {
    if ($id_autor === '') {
        $errores[] = 'Debes ingresar el ID del autor para buscarlo.';
    } else {
        $registro = $autorModel->leerPorId($id_autor);
        if (!$registro) {
            $errores[] = "No se encontró ningún autor con el ID \"{$id_autor}\".";
            $id_autor = '';
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $accion === 'actualizar') {
    if ($id_autor === '') {
        $errores[] = 'Falta el ID del autor a actualizar.';
    } else {
        $registro = $autorModel->leerPorId($id_autor);
        if (!$registro) {
            $errores[] = "No se encontró ningún autor con el ID \"{$id_autor}\".";
        }
    }

    $apellido = trim((string) ($_POST['apellido'] ?? ''));
    $nombre = trim((string) ($_POST['nombre'] ?? ''));
    $telefono = trim((string) ($_POST['telefono'] ?? ''));
    $direccion = trim((string) ($_POST['direccion'] ?? ''));
    $ciudad = trim((string) ($_POST['ciudad'] ?? ''));
    $estado = trim((string) ($_POST['estado'] ?? ''));
    $pais = trim((string) ($_POST['pais'] ?? ''));
    $cod_postal = trim((string) ($_POST['cod_postal'] ?? ''));

    if ($apellido === '') {
        $errores[] = 'El apellido es obligatorio.';
    }
    if ($nombre === '') {
        $errores[] = 'El nombre es obligatorio.';
    }

    if (empty($errores) && $registro) {
        $autorModel->id_autor = $id_autor;
        $autorModel->apellido = $apellido;
        $autorModel->nombre = $nombre;
        $autorModel->telefono = $telefono;
        $autorModel->direccion = $direccion;
        $autorModel->ciudad = $ciudad;
        $autorModel->estado = $estado;
        $autorModel->pais = $pais;
        $autorModel->cod_postal = $cod_postal;

        if ($autorModel->actualizar()) {
            header('Location: index.php?msg=actualizado');
            exit;
        }

        $errores[] = 'No se pudo actualizar el autor en la base de datos.';
    }
} elseif ($id_autor !== '') {
    $registro = $autorModel->leerPorId($id_autor);
    if (!$registro) {
        $errores[] = "No se encontró ningún autor con el ID \"{$id_autor}\". Puedes buscar otro abajo.";
        $id_autor = '';
    }
}

if ($registro && ($_SERVER['REQUEST_METHOD'] !== 'POST' || $accion !== 'actualizar')) {
    $id_autor = (string) ($registro['id_autor'] ?? $id_autor);
    $apellido = (string) ($registro['apellido'] ?? '');
    $nombre = (string) ($registro['nombre'] ?? '');
    $telefono = (string) ($registro['telefono'] ?? '');
    $direccion = (string) ($registro['direccion'] ?? '');
    $ciudad = (string) ($registro['ciudad'] ?? '');
    $estado = (string) ($registro['estado'] ?? '');
    $pais = (string) ($registro['pais'] ?? '');
    $cod_postal = (string) ($registro['cod_postal'] ?? '');
}

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Editar Autor</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item"><a href="index.php">Autores</a></li>
    <li class="breadcrumb-item active">Editar Autor</li>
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

<!-- Paso 1: Buscar autor por ID -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-search me-1"></i>
            Buscar autor por ID
        </div>
        <a href="index.php" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Volver al listado
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="editar.php" class="row g-3 align-items-end">
            <input type="hidden" name="accion" value="buscar">
            <div class="col-md-4">
                <label for="buscar_id" class="form-label">ID del autor <span class="text-danger">*</span></label>
                <input type="text" maxlength="11" class="form-control" id="buscar_id" name="id"
                       value="<?= htmlspecialchars($id_autor) ?>" placeholder="Ej. 409-56-7008" required>
            </div>
            <div class="col-md-8">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Buscar Autor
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
            Editar Autor #<?= htmlspecialchars($id_autor) ?>
        </div>
        <div class="card-body">
            <form method="POST" action="editar.php?id=<?= urlencode($id_autor) ?>" class="row g-3">
                <input type="hidden" name="accion" value="actualizar">
                <input type="hidden" name="id" value="<?= htmlspecialchars($id_autor) ?>">

                <div class="col-md-4">
                    <label for="id_autor" class="form-label">ID Autor</label>
                    <input type="text" class="form-control" id="id_autor" value="<?= htmlspecialchars($id_autor) ?>" disabled>
                </div>
                <div class="col-md-4">
                    <label for="apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
                    <input type="text" maxlength="40" class="form-control" id="apellido" name="apellido"
                           value="<?= htmlspecialchars($apellido) ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input type="text" maxlength="20" class="form-control" id="nombre" name="nombre"
                           value="<?= htmlspecialchars($nombre) ?>" required>
                </div>
                <div class="col-md-4">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" maxlength="12" class="form-control" id="telefono" name="telefono"
                           value="<?= htmlspecialchars($telefono) ?>">
                </div>
                <div class="col-md-8">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" maxlength="40" class="form-control" id="direccion" name="direccion"
                           value="<?= htmlspecialchars($direccion) ?>">
                </div>
                <div class="col-md-4">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" maxlength="20" class="form-control" id="ciudad" name="ciudad"
                           value="<?= htmlspecialchars($ciudad) ?>">
                </div>
                <div class="col-md-3">
                    <label for="estado" class="form-label">Estado</label>
                    <input type="text" maxlength="2" class="form-control" id="estado" name="estado"
                           value="<?= htmlspecialchars($estado) ?>">
                </div>
                <div class="col-md-3">
                    <label for="pais" class="form-label">País</label>
                    <input type="text" maxlength="3" class="form-control" id="pais" name="pais"
                           value="<?= htmlspecialchars($pais) ?>">
                </div>
                <div class="col-md-2">
                    <label for="cod_postal" class="form-label">Código Postal</label>
                    <input type="text" maxlength="5" class="form-control" id="cod_postal" name="cod_postal"
                           value="<?= htmlspecialchars($cod_postal) ?>">
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary">Actualizar Autor</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include $base_url . 'include/footer.php'; ?>