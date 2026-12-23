<?php

$host = "localhost";
$puerto = "3307";
$baseDatos = "dulcereserva";
$usuario = "root";
$contrasena = "";

try {
    // Conexión con la base de datos mediante PDO
    $conexion = new PDO(
        "mysql:host=$host;port=$puerto;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena
    );

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Error al conectar con la base de datos.");
}