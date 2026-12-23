<main class="container mt-5">

    <div class="row align-items-center">

        <!-- Presentación del proyecto -->
        <div class="col-12 col-lg-6">

            <h1>DulceReserva</h1>

            <h2>Gestión de encargos de pastelería</h2>

            <p>DulceReserva es una aplicación web interna dirigida
                al personal de tienda y obrador de una pastelería.</p>

            <p>Permite organizar los encargos, consultar la disponibilidad
                de productos y facilitar la planificación de la producción,
                sustituyendo el registro tradicional en papel.</p>

            <a href="index.php?action=reserva" class="btn btn-primary">
                Nuevo encargo
            </a>

            <a href="index.php?action=encargos" class="btn btn-outline-secondary">
                Consultar encargos
            </a>

        </div>

        <!-- Carrusel de productos de la pastelería -->
        <div class="col-12 col-lg-6">

            <div id="carruselProductos" class="carousel slide carousel-dark mt-4">

                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <img src="img/milhojas.jpeg" class="d-block w-100"
                            alt="Milhojas individuales preparadas en el obrador">
                    </div>

                    <div class="carousel-item">
                        <img src="img/roscones.jpeg" class="d-block w-100"
                            alt="Roscón de Reyes con fruta confitada">
                    </div>

                    <div class="carousel-item">
                        <img src="img/tartas.jpeg" class="d-block w-100"
                            alt="Tarta de chocolate decorada">
                    </div>

                </div>

                <!-- Botón anterior -->
                <button class="carousel-control-prev" type="button"
                    data-bs-target="#carruselProductos"
                    data-bs-slide="prev">

                    <span class="carousel-control-prev-icon"
                        aria-hidden="true"></span>

                    <span class="visually-hidden">Anterior</span>
                </button>

                <!-- Botón siguiente -->
                <button class="carousel-control-next" type="button"
                    data-bs-target="#carruselProductos"
                    data-bs-slide="next">

                    <span class="carousel-control-next-icon"
                        aria-hidden="true"></span>

                    <span class="visually-hidden">Siguiente</span>
                </button>

            </div>

        </div>

    </div>

    <!-- Funcionalidades de DulceReserva -->
    <section class="mt-5">

        <h2 class="text-center mb-4">
            Funcionalidades de DulceReserva
        </h2>

        <div class="row g-4">

            <!-- Tarjeta de gestión de encargos -->
            <div class="col-12 col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="card-title">Gestión de encargos</h3>

                        <p class="card-text">
                            Registrar, consultar y organizar
                            los encargos de los clientes.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de disponibilidad -->
            <div class="col-12 col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="card-title">Disponibilidad</h3>

                        <p class="card-text">
                            Consultar las fechas disponibles
                            y la capacidad de producción.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de previsión -->
            <div class="col-12 col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="card-title">Previsión del obrador</h3>

                        <p class="card-text">
                            Planificar la producción según
                            los encargos recibidos.
                        </p>
                    </div>
                </div>
            </div>

        </div>

    </section>

</main>