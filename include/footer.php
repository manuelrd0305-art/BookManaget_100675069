<?php $base = $base_url ?? ''; ?>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; BookManager <?= date('Y') ?></div>
                            <div>
                                <a href="<?= $base ?>index.php">Panel de control</a>
                                &middot;
                                <a href="<?= $base ?>views/tiendas/index.php">Tiendas</a>
                                &middot;
                                <a href="<?= $base ?>views/titulos/index.php">Títulos</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="<?= $base ?>assets/js/scripts.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="<?= $base ?>assets/js/datatables-simple-demo.js"></script>
    </body>
</html>