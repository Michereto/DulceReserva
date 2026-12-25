<!-- Contenido principal -->
<main class="container mt-5 mb-5">

    <div class="row justify-content-center">

        <div class="col-12 col-md-8 col-lg-5">

            <div class="card">
                <div class="card-body p-4">

                    <div class="text-center mb-4">

                        <img src="img/logo.svg"
                            alt="Logotipo de DulceReserva"
                            width="70" height="70">

                        <h1 class="mt-3">Crear cuenta</h1>

                        <p>Registro de nuevos usuarios.</p>

                    </div>

                    <!-- Mensaje de error -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?action=registro" method="post">

                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                Nombre
                            </label>

                            <input type="text"
                                class="form-control"
                                id="nombre"
                                name="nombre"
                                maxlength="100"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Correo electrónico
                            </label>

                            <input type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                maxlength="150"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Contraseña
                            </label>

                            <input type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                autocomplete="new-password"
                                minlength="8"
                                required>
                        </div>

                        <div class="mb-4">
                            <label for="confirmar_password" class="form-label">
                                Confirmar contraseña
                            </label>

                            <input type="password"
                                class="form-control"
                                id="confirmar_password"
                                name="confirmar_password"
                                autocomplete="new-password"
                                minlength="8"
                                required>
                        </div>

                        <div class="d-grid gap-2">

                            <button type="submit" class="btn btn-primary">
                                Crear cuenta
                            </button>

                            <a href="index.php?action=login"
                                class="btn btn-outline-secondary">
                                Volver al inicio de sesión
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</main>