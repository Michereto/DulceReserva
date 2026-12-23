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
        </div>

    </div>
</nav>