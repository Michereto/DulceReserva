<?php

// Buscar un usuario por su correo electrónico
function buscarUsuarioPorEmail($conexion, $email)
{
    $sql = "SELECT id_usuario, nombre, email, password, rol, activo
            FROM usuarios
            WHERE email = :email";

    $consulta = $conexion->prepare($sql);
    $consulta->execute(["email" => $email]);

    return $consulta->fetch(PDO::FETCH_ASSOC);
}