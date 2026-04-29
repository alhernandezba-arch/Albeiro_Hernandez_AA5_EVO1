<?php
require 'config.php';
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['usuario'] ?? '';
    $pass = $_POST['password'] ?? '';

    // 1. Buscamos al usuario en la base de datos
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->execute([$user]);
    $usuario_db = $stmt->fetch();

    // 2. Verificamos si existe y si la contraseña coincide
    if ($usuario_db && password_verify($pass, $usuario_db['password'])) {
        // Respuesta en caso de éxito
        echo json_encode([
            "status" => "success",
            "message" => "Autenticación satisfactoria"
        ]);
    } else {
        // Respuesta en caso de error
        echo json_encode([
            "status" => "error", 
            "message" => "Error en la autenticación"
        ]);
    }
}
?>