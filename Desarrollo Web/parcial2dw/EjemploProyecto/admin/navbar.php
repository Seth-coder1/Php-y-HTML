<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
    <div class="container-fluid">
        
         <a class="navbar-brand fw-bold d-flex align-items-center" href="/index.php">
            Reparaciones Electrónica
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">

                 <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php' ? 'active' : '' ?>" href="index.php">
                        Inicio
                    </a>
                </li>

                 <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='nuevo.php' ? 'active' : '' ?>" href="nuevo.php">
                        + Nueva Reparación
                    </a>
                </li>

                 <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Ver por estado
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?estado=Pendiente">Pendientes (<?= $pdo->query("SELECT COUNT(*) FROM reparaciones WHERE estado='Pendiente'")->fetchColumn() ?>)</a></li>
                        <li><a class="dropdown-item" href="index.php?estado=En reparación">En reparación (<?= $pdo->query("SELECT COUNT(*) FROM reparaciones WHERE estado='En reparación'")->fetchColumn() ?>) </a></li>
                        <li><a class="dropdown-item text-success fw-bold" href="index.php?estado=Listo para entregar">Listos para entregar (<?= $pdo->query("SELECT COUNT(*) FROM reparaciones WHERE estado='Listo para entregar'")->fetchColumn() ?>)</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="index.php">Ver todos</a></li>
                    </ul>
                </li>

                 <li class="nav-item">
                    <a class="nav-link" href="index.php?hoy=1">
                        Hoy (<?= $pdo->query("SELECT COUNT(*) FROM reparaciones WHERE DATE(fecha_ingreso) = CURDATE()")->fetchColumn() ?>)
                    </a>
                </li>
            </ul>

             <div class="d-flex align-items-center gap-3">

    
                <form class="d-flex" action="buscar.php">
                    <input class="form-control form-control-sm" type="search" name="q" placeholder="Cliente / modelo..." required minlength="2">
                    <button class="btn btn-outline-light btn-sm ms-2" type="submit">Buscar</button>
                </form>

 

             
                <div class="text-white small d-none d-lg-block">
                    <?= date('d/m/Y H:i') ?>
                </div>
            </div>
            <div class="ms-3">
    <a href="logout.php" class="btn btn-outline-danger btn-sm">
        Cerrar Sesión
    </a>
</div>
        </div>
    </div>
</nav>
 
<div style="height: 76px;"></div>