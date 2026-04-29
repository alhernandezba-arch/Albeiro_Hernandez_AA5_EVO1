<?php
// Configuración de credenciales
$host = "localhost";
$db_name = "sistema_autenticacion";
$username = "root";
$password = "";

try {
    // Establecemos la conexión
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    // Configuramos para que lance excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>