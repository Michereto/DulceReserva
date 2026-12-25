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

// Registrar un nuevo usuario
function registrarUsuario($conexion, $nombre, $email, $password)
{
    // Cifrar la contraseña mediante un hash
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, email, password, rol, activo)
            VALUES (:nombre, :email, :password, 'obrador', 1)";

    $consulta = $conexion->prepare($sql);

    return $consulta->execute([
        "nombre" => $nombre,
        "email" => $email,
        "password" => $passwordHash
    ]);
}