<?php

// Iniciar la sesión
session_start();

// Obtener la acción solicitada
$action = $_GET["action"] ?? "inicio";

// Seleccionar la página
switch ($action) {

    case "inicio":
        $titulo = "Inicio";
        $pagina = "inicio";

        require "includes/cabecera.php";
        require "includes/menu.php";
        require "vistas/inicio.php";
        require "includes/pie.php";
        break;

    case "reserva":
        $titulo = "Nuevo encargo";
        $pagina = "reserva";

        require "includes/cabecera.php";
        require "includes/menu.php";
        require "vistas/reserva.php";
        require "includes/pie.php";
        break;

    case "encargos":
        $titulo = "Encargos";
        $pagina = "encargos";

        require "includes/cabecera.php";
        require "includes/menu.php";
        require "vistas/encargos.php";
        require "includes/pie.php";
        break;    
    
    case "confirmacion":
        $titulo = "Confirmación del encargo";
        $pagina = "";

        require "includes/cabecera.php";
        require "includes/menu.php";
        require "vistas/confirmacion.php";
        require "includes/pie.php";
        break;

    case "login":
        $titulo = "Iniciar sesión";
        $pagina = "login";

        require "controladores/sesiones.php";
        require "includes/cabecera.php";
        require "includes/menu.php";
        require "vistas/login.php";
        require "includes/pie.php";
        break;

    case "logout":

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            // Eliminar los datos de la sesión
            $_SESSION = [];

            // Destruir la sesión
            session_destroy();

        }

        header("Location: index.php?action=login");
        exit;

    case "registro":
        $titulo = "Registro";
        $pagina = "registro";

        require "controladores/usuarios.php";
        require "includes/cabecera.php";
        require "includes/menu.php";
        require "vistas/registro.php";
        require "includes/pie.php";
        break;

    default:
        http_response_code(404);
        echo "Página no encontrada.";
        break;
}