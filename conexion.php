<?php
$host = 'localhost';
$dbname = 'mailbox';
$username = 'root'; // Usuario por defecto en XAMPP
$password = '';     // Sin contraseña por defecto en XAMPP

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    // Conexión exitosa
} catch (PDOException $e) {
    // Maneja el error de forma segura sin mostrar datos sensibles
    die('Error de conexión a la base de datos.');
}
