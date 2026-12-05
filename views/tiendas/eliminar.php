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

// Obtener ID desde GET (enlace de la tabla) o desde POST (buscar / confirmar)
$id = isset($_GET['id']) ? trim((string) $_GET['id']) : trim((string) ($_POST['id'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? 'buscar';

    if ($id === '') {
        $errores[] = 'Debes ingresar el ID de la tienda.';
    } else {
        $registro = $tiendaModel->leerPorId($id);

        if (!$registro) {
            $errores[] = "No se encontró ninguna tienda con el ID #{$id}.";
        } elseif ($accion === 'confirmar') {
            if ($tiendaModel->eliminar($id)) {
                header('Location: index.php?msg=eliminado');
                exit;
            }
            $errores[] = 'No se pudo eliminar la tienda en la base de datos.';
        }
    }
} elseif ($id !== '') {
    $registro = $tiendaModel->leerPorId($id);
    if (!$registro) {
        $errores[] = "No se encontró ninguna tienda con el ID #{$id}. Puedes buscar otro ID abajo.";
        $id = '';
    }
}

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Eliminar Tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Eliminar Tienda</li>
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
        <form method="POST" action="eliminar.php" class="row g-3 align-items-end">
            <input type="hidden" name="accion" value="buscar">
            <div class="col-md-4">
                <label for="id" class="form-label">ID de la tienda <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="id" name="id"
                       value="<?= htmlspecialchars($id) ?>" placeholder="Ej. 8042" required>
            </div>
            <div class="col-md-8">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Buscar Tienda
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
            Confirmar Eliminación de la Tienda #<?= htmlspecialchars((string) $registro['id_tienda']) ?>
        </div>
        <div class="card-body">
            <div class="alert alert-warning" role="alert">
                ¿Deseas eliminar esta tienda de forma permanente? Esta acción no se puede deshacer.
            </div>

            <dl class="row mb-4">
                <dt class="col-sm-3">ID:</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) $registro['id_tienda']) ?></dd>

                <dt class="col-sm-3">Nombre:</dt>
                <dd class="col-sm-9"><strong><?= htmlspecialchars((string) ($registro['nombre_tienda'] ?? '')) ?></strong></dd>

                <dt class="col-sm-3">Dirección:</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) ($registro['direcc_tienda'] ?? '')) ?></dd>

                <dt class="col-sm-3">Ciudad:</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) ($registro['ciudad'] ?? '')) ?></dd>

                <dt class="col-sm-3">Estado:</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) ($registro['estado'] ?? '')) ?></dd>

                <dt class="col-sm-3">País:</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) ($registro['pais'] ?? '')) ?></dd>

                <dt class="col-sm-3">Código postal:</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) ($registro['cod_postal'] ?? '')) ?></dd>

                <dt class="col-sm-3">Términos:</dt>
                <dd class="col-sm-9"><?= htmlspecialchars((string) ($registro['terminos'] ?? '')) ?></dd>
            </dl>

            <form method="POST" action="eliminar.php" class="d-flex gap-2">
                <input type="hidden" name="accion" value="confirmar">
                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $registro['id_tienda']) ?>">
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