<!-- Contenido principal -->
<main class="container mt-5">

    <!-- Ruta de navegación -->
    <nav aria-label="Ruta de navegación">
        <ol class="breadcrumb">

            <li class="breadcrumb-item">
                <a href="index.php">Inicio</a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">
                Encargos
            </li>

        </ol>
    </nav>

    <!-- Título de la página -->
    <div class="row align-items-center mb-4">

        <div class="col-12 col-md-8">
            <h1>Gestión de encargos</h1>
            <p>Consulta y organiza los encargos de la pastelería.</p>
        </div>

        <div class="col-12 col-md-4 text-md-end">
            <a href="index.php?action=reserva" class="btn btn-primary">
                + Nuevo encargo
            </a>
        </div>

    </div>

    <!-- Formulario de búsqueda y filtros -->
    <div class="card mb-4">
        <div class="card-body">

            <!-- Ejemplo de estilo directo (RA2.b) -->
            <h2 class="mb-3" style="color: var(--color-principal);">Filtrar encargos</h2>

            <form>

                <div class="row">

                    <!-- Búsqueda de cliente -->
                    <div class="col-12 col-md-6 col-lg-3 mb-3">

                        <label for="buscar" class="form-label">
                            Buscar cliente
                        </label>

                        <input type="search" class="form-control"
                            id="buscar"
                            placeholder="Nombre o teléfono">

                    </div>

                    <!-- Fecha -->
                    <div class="col-12 col-md-6 col-lg-3 mb-3">

                        <label for="fecha" class="form-label">
                            Fecha de recogida
                        </label>

                        <input type="date" class="form-control"
                            id="fecha">

                    </div>

                    <!-- Producto -->
                    <div class="col-12 col-md-6 col-lg-3 mb-3">

                        <label for="producto" class="form-label">
                            Producto
                        </label>

                        <select class="form-select" id="producto">

                            <option value="">Todos los productos</option>
                            <option value="milhojas">Milhojas individuales</option>
                            <option value="roscon">Roscón de Reyes</option>
                            <option value="tarta_milhojas">Tarta de milhojas</option>

                        </select>

                    </div>

                    <!-- Estado -->
                    <div class="col-12 col-md-6 col-lg-3 mb-3">

                        <label for="estado" class="form-label">
                            Estado
                        </label>

                        <select class="form-select" id="estado">

                            <option value="">Todos los estados</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="preparado">Preparado</option>
                            <option value="recogido">Recogido</option>
                            <option value="cancelado">Cancelado</option>

                        </select>

                    </div>

                </div>

                <!-- Botones de búsqueda -->
                <button type="button" class="btn btn-primary">
                    Buscar
                </button>

                <button type="reset" class="btn btn-outline-secondary">
                    Limpiar filtros
                </button>

            </form>

        </div>
    </div>

    <!-- Listado de encargos -->
    <div class="card">
        <div class="card-body">

            <!-- Ejemplo de estilo externo equivalente (RA2.b) -->
            <h2 class="mb-3 titulo-seccion">Listado de encargos</h2>

            <p class="text-muted">
                Datos de ejemplo para la maquetación de la interfaz.
            </p>

            <!-- Tabla responsive -->
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <caption class="visually-hidden">
                        Listado de encargos de pastelería
                    </caption>

                    <thead>
                        <tr>
                            <th scope="col">N.º</th>
                            <th scope="col">Cliente</th>
                            <th scope="col">Producto</th>
                            <th scope="col">Cantidad</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Hora</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <!-- Encargo 001 -->
                        <tr>
                            <th scope="row">001</th>
                            <td>Ana López</td>
                            <td>Milhojas individuales</td>
                            <td>10</td>
                            <td>14/12/2026</td>
                            <td>09:30</td>
                            <td>
                                <span class="badge estado-pendiente">
                                    Pendiente
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        aria-label="Ver encargo 001">
                                        Ver
                                    </button>

                                    <button type="button"
                                        class="btn btn-primary btn-sm"
                                        aria-label="Editar encargo 001">
                                        Editar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Encargo 002 -->
                        <tr>
                            <th scope="row">002</th>
                            <td>Carlos Ruiz</td>
                            <td>Roscón de nata</td>
                            <td>2</td>
                            <td>04/01/2027</td>
                            <td>11:00</td>
                            <td>
                                <span class="badge estado-preparado">
                                    Preparado
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        aria-label="Ver encargo 002">
                                        Ver
                                    </button>

                                    <button type="button"
                                        class="btn btn-primary btn-sm"
                                        aria-label="Editar encargo 002">
                                        Editar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Encargo 003 -->
                        <tr>
                            <th scope="row">003</th>
                            <td>Laura García</td>
                            <td>Tarta de milhojas (10 personas)</td>
                            <td>1</td>
                            <td>12/12/2026</td>
                            <td>12:30</td>
                            <td>
                                <span class="badge estado-recogido">
                                    Recogido
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        aria-label="Ver encargo 003">
                                        Ver
                                    </button>

                                    <button type="button"
                                        class="btn btn-primary btn-sm"
                                        disabled>
                                        Editar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Encargo 004 -->
                        <tr>
                            <th scope="row">004</th>
                            <td>Pedro Martín</td>
                            <td>Milhojas individuales</td>
                            <td>6</td>
                            <td>13/12/2026</td>
                            <td>17:00</td>
                            <td>
                                <span class="badge estado-cancelado">
                                    Cancelado
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        aria-label="Ver encargo 004">
                                        Ver
                                    </button>

                                    <button type="button"
                                        class="btn btn-primary btn-sm"
                                        disabled>
                                        Editar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Encargo 005 -->
                        <tr>
                            <th scope="row">005</th>
                            <td>María Sánchez</td>
                            <td>Roscón de crema</td>
                            <td>3</td>
                            <td>05/01/2027</td>
                            <td>10:00</td>
                            <td>
                                <span class="badge estado-pendiente">
                                    Pendiente
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        aria-label="Ver encargo 005">
                                        Ver
                                    </button>

                                    <button type="button"
                                        class="btn btn-primary btn-sm"
                                        aria-label="Editar encargo 005">
                                        Editar
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Encargo 006 -->
                        <tr>
                            <th scope="row">006</th>
                            <td>David Pérez</td>
                            <td>Tarta de milhojas (15 personas)</td>
                            <td>1</td>
                            <td>12/12/2026</td>
                            <td>20:00</td>
                            <td>
                                <span class="badge estado-preparado">
                                    Preparado
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        aria-label="Ver encargo 006">
                                        Ver
                                    </button>

                                    <button type="button"
                                        class="btn btn-primary btn-sm"
                                        aria-label="Editar encargo 006">
                                        Editar
                                    </button>
                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- Información del listado -->
            <p class="text-muted text-center">
                Mostrando 6 encargos de ejemplo.
            </p>

            <!-- Paginación -->
            <nav aria-label="Paginación de encargos">

                <ul class="pagination justify-content-center mb-0">

                    <li class="page-item disabled">
                        <span class="page-link">Anterior</span>
                    </li>

                    <li class="page-item active" aria-current="page">
                        <span class="page-link">1</span>
                    </li>

                    <li class="page-item disabled">
                        <span class="page-link">2</span>
                    </li>

                    <li class="page-item disabled">
                        <span class="page-link">3</span>
                    </li>

                    <li class="page-item disabled">
                        <span class="page-link">Siguiente</span>
                    </li>

                </ul>

            </nav>

        </div>
    </div>

</main>
