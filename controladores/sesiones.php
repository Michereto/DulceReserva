<?php

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelos/usuarios.php";

$error = "";

// Comprobar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validar los datos recibidos
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {

        $error = "Introduce un correo y una contraseña válidos.";

    } else {

        try {

            $usuario = buscarUsuarioPorEmail($conexion, $email);

            // Comprobar usuario, estado y contraseña
            if ($usuario && $usuario["activo"] == 1
                && password_verify($password, $usuario["password"])) {

                session_regenerate_id(true);

                $_SESSION["id_usuario"] = $usuario["id_usuario"];
                $_SESSION["nombre"] = $usuario["nombre"];
                $_SESSION["rol"] = $usuario["rol"];

                header("Location: index.php");
                exit;

            } else {

                $error = "Correo electrónico o contraseña incorrectos.";

            }

        } catch (PDOException $e) {

            $error = "No se ha podido iniciar sesión. Inténtalo de nuevo.";

        }
    }
}