<?php
session_start();

$url = "https://app-919448b4-e053-4b3f-908e-162517214223.cleverapps.io/login_api.php";

$data = [
    "Identificacion" => $_POST["Identificacion"],
    "clave" => $_POST["clave"]
];

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_TIMEOUT => 15
]);

$response = curl_exec($ch);

if ($response === false) {
    die("No se pudo conectar con la API");
}

curl_close($ch);

$result = json_decode($response, true);

if ($result["success"]) {
    $_SESSION = array_merge($_SESSION, $result["user"]);
    header("Location: ../deshboard.php");
    exit;
}

header("Location: ../index.php?m=Credenciales incorrectas");