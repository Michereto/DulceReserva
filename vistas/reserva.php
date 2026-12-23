<!-- Contenido principal -->
<main class="container mt-5">

    <!-- Ruta de navegación -->
    <nav aria-label="Ruta de navegación">
        <ol class="breadcrumb">

            <li class="breadcrumb-item">
                <a href="index.php">Inicio</a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">
                Nuevo encargo
            </li>

        </ol>
    </nav>

    <h1>Nuevo encargo</h1>

    <p>Introduce los datos del cliente y del producto solicitado.</p>

    <div class="row g-4">

        <!-- Formulario de nuevo encargo -->
        <div class="col-12 col-lg-7">

            <div class="card h-100">
                <div class="card-body">

                    <form action="index.php?action=confirmacion" method="post">

                        <!-- Datos del cliente -->
                        <h2 class="mb-3">Datos del cliente</h2>

                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                Nombre y apellidos
                            </label>

                            <input type="text" class="form-control"
                                id="nombre" name="nombre"
                                placeholder="Nombre y apellidos del cliente"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">
                                Teléfono
                            </label>

                            <input type="tel" class="form-control"
                                id="telefono" name="telefono"
                                placeholder="Teléfono de contacto"
                                required>
                        </div>

                        <hr>

                        <!-- Datos del encargo -->
                        <h2 class="mb-3">Datos del encargo</h2>

                        <div class="row">

                            <!-- Producto -->
                            <div class="col-12 col-md-6 mb-3">

                                <label for="producto" class="form-label">
                                    Producto
                                </label>

                                <select class="form-select"
                                    id="producto" name="producto" required>

                                    <option value="" selected disabled>
                                        Selecciona un producto
                                    </option>

                                    <option value="milhojas">
                                        Milhojas individuales
                                    </option>

                                    <option value="roscon">
                                        Roscón de Reyes
                                    </option>

                                    <option value="tarta_milhojas">
                                        Tarta de milhojas
                                    </option>

                                </select>

                            </div>

                            <!-- Variedad o formato -->
                            <div class="col-12 col-md-6 mb-3">

                                <label for="variedad" class="form-label">
                                    Variedad / formato
                                </label>

                                <select class="form-select"
                                    id="variedad" name="variedad" required>

                                    <option value="" selected disabled>
                                        Selecciona una opción
                                    </option>

                                    <option value="sin_variedad">
                                        Sin variedad
                                    </option>

                                    <optgroup label="Roscones">
                                        <option value="normal">Normal</option>
                                        <option value="crema">Crema</option>
                                        <option value="nata">Nata</option>
                                        <option value="trufa">Trufa</option>
                                    </optgroup>

                                    <optgroup label="Tartas de milhojas">
                                        <option value="8">8 personas</option>
                                        <option value="10">10 personas</option>
                                        <option value="12">12 personas</option>
                                        <option value="15">15 personas</option>
                                        <option value="20">20 personas</option>
                                    </optgroup>

                                </select>

                            </div>

                        </div>

                        <div class="row">

                            <!-- Cantidad -->
                            <div class="col-12 col-md-3 mb-3">

                                <label for="cantidad" class="form-label">
                                    Cantidad
                                </label>

                                <input type="number" class="form-control"
                                    id="cantidad" name="cantidad"
                                    min="1" value="1" required>

                            </div>

                            <!-- Fecha de recogida -->
                            <div class="col-12 col-md-5 mb-3">

                                <label for="fecha" class="form-label">
                                    Fecha de recogida
                                </label>

                                <input type="date" class="form-control"
                                    id="fecha" name="fecha" required>

                            </div>

                            <!-- Hora de recogida -->
                            <div class="col-12 col-md-4 mb-3">

                                <label for="hora" class="form-label">
                                    Hora de recogida
                                </label>

                                <input type="time" class="form-control"
                                    id="hora" name="hora"
                                    min="07:30" max="21:00" required>

                            </div>

                        </div>

                        <!-- Observaciones -->
                        <div class="mb-3">

                            <label for="observaciones" class="form-label">
                                Observaciones
                            </label>

                            <textarea class="form-control"
                                id="observaciones" name="observaciones"
                                rows="3"
                                placeholder="Indicaciones especiales del encargo"></textarea>

                        </div>

                        <!-- Botones del formulario -->
                        <button type="submit" class="btn btn-primary">
                            Continuar
                        </button>

                        <a href="index.php" class="btn btn-outline-secondary">
                            Cancelar
                        </a>

                    </form>

                </div>
            </div>

        </div>

        <!-- Calendario de disponibilidad -->
        <div class="col-12 col-lg-5">

            <div class="card h-100">
                <div class="card-body">

                    <h2 class="text-center mb-4">Disponibilidad</h2>

                    <!-- Aviso de disponibilidad según el producto -->

                    <div id="avisoProducto" class="border rounded p-3 text-center mb-4">
                        <h3>Calendario de disponibilidad</h3>

                        <p id="textoAvisoProducto" class="mb-0">
                            Selecciona milhojas individuales para consultar su disponibilidad.
                        </p>
                    </div>

                    <!-- Calendario generado con JavaScript -->
                    <div id="calendario" class="border rounded p-3 text-center mb-4">
                        <h3>Calendario de disponibilidad</h3>
                        <p>Milhojas individuales</p>

                        <!-- Controles de navegación del calendario -->

                        <div class="d-flex align-items-center gap-2 mb-3">

                            <button type="button" id="mesAnterior"
                                class="btn btn-primary"
                                aria-label="Mes anterior">
                                &lt;
                            </button>

                            <select id="selectorMes" class="form-select"
                                aria-label="Seleccionar mes">
                            </select>

                            <select id="selectorAnio" class="form-select"
                                aria-label="Seleccionar año">
                            </select>

                            <button type="button" id="mesSiguiente"
                                class="btn btn-primary"
                                aria-label="Mes siguiente">
                                &gt;
                            </button>

                        </div>

                        <table class="table table-bordered text-center">
                            <thead>
                                <tr>
                                    <th colspan="7" id="tituloCalendario"></th>
                                </tr>
                                <tr>
                                    <th scope="col">L</th>
                                    <th scope="col">M</th>
                                    <th scope="col">X</th>
                                    <th scope="col">J</th>
                                    <th scope="col">V</th>
                                    <th scope="col">S</th>
                                    <th scope="col">D</th>
                                </tr>
                            </thead>
                            <tbody id="diasCalendario"></tbody>
                        </table>

                        <!-- Leyenda de disponibilidad -->

                        <div class="leyenda-calendario">

                            <div class="leyenda-disponible">
                                ✓ Disponible
                            </div>

                            <div class="leyenda-limitado">
                                ! Limitado
                            </div>

                            <div class="leyenda-completo">
                                × Completo
                            </div>

                            <div class="leyenda-no-disponible">
                                — No disponible
                            </div>

                        </div>

                        <!-- Información del día seleccionado -->

                        <div id="mensajeCalendario" class="mt-3"
                            aria-live="polite"></div>

                        <div id="detalleDisponibilidad"
                            class="mt-3 text-start"></div>

                    </div>

                    <p>
                        Consulta la disponibilidad de las milhojas individuales
                        antes de registrar un encargo.
                    </p>

                    <p>
                        <strong>Horario de recogida:</strong>
                        de 07:30 a 21:00.
                    </p>

                </div>
            </div>

        </div>

    </div>

</main>

<!-- Scripts del calendario -->
<script src="js/datos-prueba.js"></script>
<script src="js/calendario.js"></script>
<script src="js/delegacion_eventos.js"></script>
