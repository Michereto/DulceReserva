<!-- Contenido principal -->
<main class="container mt-5 mb-5">

    <!-- Ruta de navegación -->
    <nav aria-label="Ruta de navegación">
        <ol class="breadcrumb">

            <li class="breadcrumb-item">
                <a href="index.php">Inicio</a>
            </li>

            <li class="breadcrumb-item">
                <a href="index.php?action=reserva">Nuevo encargo</a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">
                Confirmación
            </li>

        </ol>
    </nav>

    <!-- Tarjeta de confirmación -->
    <div class="row justify-content-center">

        <div class="col-12 col-md-10 col-lg-8">

            <div class="card">
                <div class="card-body p-4">

                    <!-- Mensaje de confirmación -->
                    <div class="text-center mb-4">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="64" height="64"
                            fill="currentColor"
                            class="text-success mb-3"
                            viewBox="0 0 16 16"
                            aria-hidden="true">

                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>

                            <path d="M10.97 4.97a.75.75 0 0 1 1.08 1.04l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>

                        </svg>

                        <h1>Confirmación del encargo</h1>

                        <p>
                            Ejemplo de confirmación de un nuevo encargo.
                        </p>

                    </div>

                    <hr>

                    <!-- Resumen del encargo -->
                    <h2 class="mb-4">Resumen del encargo</h2>

                    <dl class="row">

                        <dt class="col-sm-5">N.º de encargo</dt>
                        <dd class="col-sm-7">000125</dd>

                        <dt class="col-sm-5">Cliente</dt>
                        <dd class="col-sm-7">Ana López García</dd>

                        <dt class="col-sm-5">Teléfono</dt>
                        <dd class="col-sm-7">600 123 456</dd>

                        <dt class="col-sm-5">Producto</dt>
                        <dd class="col-sm-7">Milhojas individuales</dd>

                        <dt class="col-sm-5">Cantidad</dt>
                        <dd class="col-sm-7">10 unidades</dd>

                        <dt class="col-sm-5">Fecha de recogida</dt>
                        <dd class="col-sm-7">14/12/2026</dd>

                        <dt class="col-sm-5">Hora de recogida</dt>
                        <dd class="col-sm-7">17:30</dd>

                        <dt class="col-sm-5">Observaciones</dt>
                        <dd class="col-sm-7">Sin observaciones</dd>

                        <dt class="col-sm-5">Estado</dt>
                        <dd class="col-sm-7">
                            <span class="badge estado-pendiente">
                                Pendiente
                            </span>
                        </dd>

                    </dl>

                    <hr>

                    <!-- Información de la fase actual -->
                    <p class="text-muted text-center">
                        Datos de ejemplo. El encargo todavía no se
                        almacena en la base de datos.
                    </p>

                    <!-- Botones de navegación -->
                    <div class="d-grid d-sm-flex justify-content-center gap-3">

                        <a href="index.php?action=encargos" class="btn btn-primary">
                            Consultar encargos
                        </a>

                        <a href="index.php?action=reserva" class="btn btn-outline-secondary">
                            Nuevo encargo
                        </a>

                    </div>

                </div>
            </div>

        </div>

    </div>

</main>