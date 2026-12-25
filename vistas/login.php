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

                        <h1 class="mt-3">Iniciar sesión</h1>

                        <p>Accede a la gestión de encargos.</p>

                    </div>

                    <!-- Mensaje de error -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>

                    <!-- Formulario de inicio de sesión -->
                    <form action="index.php?action=login" method="post">

                        <div class="mb-3">

                            <label for="email" class="form-label">
                                Correo electrónico
                            </label>

                            <input type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                autocomplete="username"
                                required>

                        </div>

                        <div class="mb-4">

                            <label for="password" class="form-label">
                                Contraseña
                            </label>

                            <input type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                required>

                        </div>

                        <div class="d-grid">

                            <button type="submit" class="btn btn-primary">
                                Iniciar sesión
                            </button>

                        </div>

                    </form>

                    <!-- Enlace al registro de usuarios -->
                    <div class="text-center mt-3">

                        <p class="mb-0">
                            ¿No tienes cuenta?
                            <a href="index.php?action=registro">Crear cuenta</a>
                        </p>

                    </div>

                </div>
            </div>

        </div>

    </div>

</main>