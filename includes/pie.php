<!-- Pie de página -->
<footer class="pie-pagina mt-5 py-4">
    <div class="container">
        <div class="row">

            <!-- Información del proyecto -->
            <div class="col-12 col-md-4 mb-3">
                <img src="img/logo.svg" alt="Logotipo de DulceReserva"
                    width="40" height="40">
                <p class="fw-bold">DulceReserva</p>
                <p>Gestión de encargos de pastelería.</p>
            </div>

            <!-- Enlaces de navegación -->
            <div class="col-12 col-md-4 mb-3">
                <p class="fw-bold">Navegación</p>
                <ul class="list-unstyled">
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="index.php?action=reserva">Nuevo encargo</a></li>
                    <li><a href="index.php?action=encargos">Encargos</a></li>
                </ul>
            </div>

            <!-- Redes sociales -->
            <div class="col-12 col-md-4 mb-3">
                <p class="fw-bold">Redes sociales</p>

                <a href="https://www.instagram.com/"
                    target="_blank" rel="noopener noreferrer">
                    <img src="icons/instagram.svg"
                        alt="Instagram" width="24" height="24" class="me-3">
                </a>

                <a href="https://www.facebook.com/"
                    target="_blank" rel="noopener noreferrer">
                    <img src="icons/facebook.svg"
                        alt="Facebook" width="24" height="24">
                </a>
            </div>

        </div>

        <hr>

        <p class="text-center mb-0">
            &copy; <?= date("Y") ?> DulceReserva - Proyecto Intermodular DAW
        </p>
    </div>
</footer>

<script src="bootstrap/bootstrap.bundle.min.js"></script>

</body>

</html>