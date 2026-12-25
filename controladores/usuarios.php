<?php

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelos/usuarios.php";

$error = "";

// Comprobar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = $_POST["nombre"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirmarPassword = $_POST["confirmar_password"] ?? "";

    // Comprobar que los datos recibidos son cadenas
    if (!is_string($nombre) || !is_string($email)
        || !is_string($password) || !is_string($confirmarPassword)) {

        $error = "Los datos recibidos no son válidos.";

    } else {

        $nombre = trim($nombre);
        $email = trim($email);

        // Validar los datos del formulario
        if ($nombre === "" || mb_strlen($nombre) > 100) {

            $error = "Introduce un nombre válido.";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || mb_strlen($email) > 150) {

            $error = "Introduce un correo electrónico válido.";

        } elseif (strlen($password) < 8 || strlen($password) > 72
            || strpos($password, "\0") !== false) {

            $error = "La contraseña debe tener entre 8 y 72 bytes y no contener caracteres nulos.";

        } elseif ($password !== $confirmarPassword) {

            $error = "Las contraseñas no coinciden.";

        } else {

            try {

                // Comprobar si el correo ya está registrado
                if (buscarUsuarioPorEmail($conexion, $email)) {

                    $error = "El correo electrónico ya está registrado.";

                } else {

                    registrarUsuario($conexion, $nombre, $email, $password);

                    header("Location: index.php?action=login");
                    exit;

                }

            } catch (PDOException $e) {

                $error = "No se ha podido registrar el usuario.";

            }
        }
    }
}