<?php
$base_url = '../../';
$pagina_activa = 'tiendas';

require_once $base_url . 'config/database.php';
require_once $base_url . 'models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$errores = [];
$id_tienda = '';
$nombre_tienda = '';
$direcc_tienda = '';
$ciudad = '';
$estado = '';
$pais = '';
$cod_postal = '';
$terminos = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_tienda = trim((string) ($_POST['id_tienda'] ?? ''));
    $nombre_tienda = trim((string) ($_POST['nombre_tienda'] ?? ''));
    $direcc_tienda = trim((string) ($_POST['direcc_tienda'] ?? ''));
    $ciudad = trim((string) ($_POST['ciudad'] ?? ''));
    $estado = trim((string) ($_POST['estado'] ?? ''));
    $pais = trim((string) ($_POST['pais'] ?? ''));
    $cod_postal = trim((string) ($_POST['cod_postal'] ?? ''));
    $terminos = trim((string) ($_POST['terminos'] ?? ''));

    // Validaciones básicas
    if ($id_tienda === '') {
        $errores[] = 'El ID de la tienda es obligatorio.';
    }
    if ($nombre_tienda === '') {
        $errores[] = 'El nombre de la tienda es obligatorio.';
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

    if (empty($errores)) {
        $tiendaModel->id_tienda = $id_tienda;
        $tiendaModel->nombre_tienda = $nombre_tienda;
        $tiendaModel->direcc_tienda = $direcc_tienda;
        $tiendaModel->ciudad = $ciudad;
        $tiendaModel->estado = $estado;
        $tiendaModel->pais = $pais;
        $tiendaModel->cod_postal = $cod_postal;
        $tiendaModel->terminos = $terminos;

        if ($tiendaModel->crear()) {
            header('Location: index.php?msg=creado');
            exit;
        } else {
            $errores[] = 'No se pudo guardar la tienda en la base de datos.';
        }
    }
}

include $base_url . 'include/header.php';
?>

<h1 class="mt-4">Nueva Tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= $base_url ?>index.php">Panel de control</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Nueva Tienda</li>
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
            <i class="fas fa-store me-1"></i>
            Registrar Nueva Tienda
        </div>
        <a href="index.php" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Volver al listado
        </a>
    </div>
    <div class="card-body">
        <form method="POST" action="crear.php" novalidate>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="id_tienda" class="form-label">ID <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="id_tienda" name="id_tienda"
                           maxlength="4" required value="<?= htmlspecialchars($id_tienda) ?>"
                           placeholder="Ej. 8042">
                </div>
                <div class="col-md-8">
                    <label for="nombre_tienda" class="form-label">Nombre <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda"
                           maxlength="100" required value="<?= htmlspecialchars($nombre_tienda) ?>"
                           placeholder="Ej. Librería Central">
                </div>
                <div class="col-md-8">
                    <label for="direcc_tienda" class="form-label">Dirección <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="direcc_tienda" name="direcc_tienda"
                           maxlength="150" required value="<?= htmlspecialchars($direcc_tienda) ?>"
                           placeholder="Ej. Av. Duarte #120">
                </div>
                <div class="col-md-4">
                    <label for="ciudad" class="form-label">Ciudad <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad"
                           maxlength="80" required value="<?= htmlspecialchars($ciudad) ?>"
                           placeholder="Ej. Santo Domingo">
                </div>
                <div class="col-md-4">
                    <label for="estado" class="form-label">Estado <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="estado" name="estado"
                           maxlength="80" required value="<?= htmlspecialchars($estado) ?>">
                </div>
                <div class="col-md-4">
                    <label for="pais" class="form-label">País <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="pais" name="pais"
                           maxlength="80" required value="<?= htmlspecialchars($pais) ?>">
                </div>
                <div class="col-md-4">
                    <label for="cod_postal" class="form-label">Código postal <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="cod_postal" name="cod_postal"
                           maxlength="20" required value="<?= htmlspecialchars($cod_postal) ?>">
                </div>
                <div class="col-12">
                    <label for="terminos" class="form-label">Términos</label>
                    <textarea class="form-control" id="terminos" name="terminos" rows="3"><?= htmlspecialchars($terminos) ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Guardar Tienda
                </button>
                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php include $base_url . 'include/footer.php'; ?>