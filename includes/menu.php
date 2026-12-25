<!-- Menú de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark menu-principal">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <img src="img/logo.svg" alt="Logotipo de DulceReserva"
                width="40" height="40" class="me-2">
            DulceReserva
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
            aria-controls="menu"
            aria-expanded="false"
            aria-label="Abrir menú">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link <?= $pagina === 'inicio' ? 'active' : '' ?>"
                        href="index.php">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $pagina === 'reserva' ? 'active' : '' ?>"
                        href="index.php?action=reserva">Nuevo encargo</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $pagina === 'encargos' ? 'active' : '' ?>"
                        href="index.php?action=encargos">Encargos</a>
                </li>

            </ul>

            <!-- Información del usuario conectado -->
        <div class="d-flex align-items-center gap-3 ms-lg-3 mt-3 mt-lg-0">

            <?php if (isset($_SESSION["id_usuario"])): ?>

                <span class="text-white">
                    <?= htmlspecialchars($_SESSION["nombre"], ENT_QUOTES, 'UTF-8') ?>
                    (<?= htmlspecialchars($_SESSION["rol"], ENT_QUOTES, 'UTF-8') ?>)
                </span>

                <form action="index.php?action=logout" method="post" class="mb-0">
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Cerrar sesión
                    </button>
                </form>

            <?php else: ?>

                <a href="index.php?action=login" class="btn btn-outline-light btn-sm">
                    Iniciar sesión
                </a>

            <?php endif; ?>

        </div>

    </div>
</nav>