<?php
header("Content-Type: application/json");

require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data["Identificacion"]) || empty($data["clave"])) {
    echo json_encode([
        "success" => false,
        "message" => "Datos incompletos"
    ]);
    exit;
}

$identificacion = $data["Identificacion"];
$clave = hash("sha256", $data["clave"]);

$stmt = $pdo->prepare(
    "SELECT IdUsuario, Identificacion, Nombre, Apellido, IdRol
     FROM usuario
     WHERE Identificacion = ? AND Clave = ?"
);
$stmt->execute([$identificacion, $clave]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo json_encode([
        "success" => true,
        "user" => $user
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Credenciales incorrectas"
    ]);
}