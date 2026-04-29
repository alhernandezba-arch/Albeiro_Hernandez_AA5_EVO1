<?php
require 'config.php';

// Definimos que la respuesta será en formato JSON
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibimos datos del servicio (pueden venir por $_POST o php://input)
    $user = $_POST['usuario'] ?? '';
    $pass = $_POST['password'] ?? '';

    if (!empty($user) && !empty($pass)) {
        // Ciframos la contraseña antes de guardarla
        $pass_hashed = password_hash($pass, PASSWORD_BCRYPT);

        try {
            $stmt = $pdo->prepare("INSERT INTO usuarios (usuario, password) VALUES (?, ?)");
            $stmt->execute([$user, $pass_hashed]);
            echo json_encode(["status" => "success", "message" => "Usuario registrado con éxito"]);
        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => "El usuario ya existe"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Campos incompletos"]);
    }
}
?>