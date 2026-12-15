<?php
$servidor = "localhost";
$usuario = "root";
$password = ""; // Por defecto en XAMPP suele estar vacío
$base_datos = "anime"; // Asegúrate de que este sea el nombre exacto de tu base de datos en phpMyAdmin

try {
    $pdo = new PDO("mysql:host=$servidor;dbname=$base_datos;charset=utf8", $usuario, $password);
    // Configurar el modo de error de PDO para excepciones
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión a la base de datos: " . $e->getMessage();
    exit();
}
?>