<?php $base = $base_url ?? ''; ?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>BookManager - Panel Administrativo</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="<?= $base ?>assets/css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="<?= $base ?>index.php">
                <i class="fas fa-book-reader me-2 text-primary"></i>BookManager
            </a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!">
                <i class="fas fa-bars"></i>
            </button>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user fa-fw"></i> Admin
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="<?= $base ?>index.php">Panel Principal</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li><a class="dropdown-item" href="<?= $base ?>views/tiendas/index.php">Tiendas</a></li>
                        <li><a class="dropdown-item" href="<?= $base ?>views/titulos/index.php">Títulos</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Principal</div>
                            <a class="nav-link <?= ($pagina_activa ?? '') === 'inicio' ? 'active' : '' ?>" href="<?= $base ?>index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Panel de control
                            </a>

                            <div class="sb-sidenav-menu-heading">Gestión</div>

                            <!-- Modulo de autores -->
                            <a class="nav-link <?= ($pagina_activa ?? '') === 'autores' ? 'active' : 'collapsed' ?>" href="#" data-bs-toggle="collapse" data-bs-target="#collapseAutores" aria-expanded="<?= ($pagina_activa ?? '') === 'autores' ? 'true' : 'false' ?>" aria-controls="collapseAutores">
                                <div class="sb-nav-link-icon"><i class="fas fa-user-pen"></i></div>
                                Autores
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>

                            <div class="collapse <?= ($pagina_activa ?? '') === 'autores' ? 'show' : '' ?>" id="collapseAutores" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="<?= $base ?>views/autores/index.php">Listado de autores</a>
                                    <a class="nav-link" href="<?= $base ?>views/autores/crear.php">Registrar nuevos autores</a>
                                    <a class="nav-link" href="<?= $base ?>views/autores/editar.php">Editar autores</a>
                                    <a class="nav-link" href="<?= $base ?>views/autores/eliminar.php">Eliminar autores</a>
                                </nav>
                            </div>

                            <!-- Módulo Tiendas -->
                            <a class="nav-link <?= ($pagina_activa ?? '') === 'tiendas' ? 'active' : 'collapsed' ?>" href="#" data-bs-toggle="collapse" data-bs-target="#collapseTiendas" aria-expanded="<?= ($pagina_activa ?? '') === 'tiendas' ? 'true' : 'false' ?>" aria-controls="collapseTiendas">
                                <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                                Tiendas
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse <?= ($pagina_activa ?? '') === 'tiendas' ? 'show' : '' ?>" id="collapseTiendas" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="<?= $base ?>views/tiendas/index.php">Listado de tiendas</a>
                                    <a class="nav-link" href="<?= $base ?>views/tiendas/crear.php">Crear nueva tienda</a>
                                    <a class="nav-link" href="<?= $base ?>views/tiendas/editar.php">Editar tienda</a>
                                    <a class="nav-link" href="<?= $base ?>views/tiendas/eliminar.php">Eliminar tienda</a>
                                </nav>
                            </div>

                            <!-- Módulo Títulos -->
                            <a class="nav-link <?= ($pagina_activa ?? '') === 'titulos' ? 'active' : 'collapsed' ?>" href="#" data-bs-toggle="collapse" data-bs-target="#collapseTitulos" aria-expanded="<?= ($pagina_activa ?? '') === 'titulos' ? 'true' : 'false' ?>" aria-controls="collapseTitulos">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                Títulos
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse <?= ($pagina_activa ?? '') === 'titulos' ? 'show' : '' ?>" id="collapseTitulos" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="<?= $base ?>views/titulos/index.php">Catálogo de títulos</a>
                                    <a class="nav-link" href="<?= $base ?>views/titulos/crear.php">Crear nuevo título</a>
                                    <a class="nav-link" href="<?= $base ?>views/titulos/editar.php">Editar título</a>
                                    <a class="nav-link" href="<?= $base ?>views/titulos/eliminar.php">Eliminar título</a>
                                </nav>
                            </div>

                            <!-- Módulo Ventas -->
                            <a class="nav-link <?= ($pagina_activa ?? '') === 'ventas' ? 'active' : 'collapsed' ?>" href="#" data-bs-toggle="collapse" data-bs-target="#collapseVentas" aria-expanded="<?= ($pagina_activa ?? '') === 'ventas' ? 'true' : 'false' ?>" aria-controls="collapseVentas">
                                <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
                                Ventas
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>

                            <div class="collapse <?= ($pagina_activa ?? '') === 'ventas' ? 'show' : '' ?>" id="collapseVentas" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="<?= $base ?>views/ventas/index.php">Catálogo de ventas</a>
                                    <a class="nav-link" href="<?= $base ?>views/ventas/crear.php">Registrar nueva venta</a>
                                    <a class="nav-link" href="<?= $base ?>views/ventas/editar.php">Editar venta</a>
                                    <a class="nav-link" href="<?= $base ?>views/ventas/eliminar.php">Eliminar venta</a>
                                </nav>
                            </div>

                        
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Conectado como:</div>
                        Administrador
                    </div>
                </nav>
            </div>

            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">