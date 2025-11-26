<?php

require "../app/functions.php";

$dataFile = "../app/users.json";
$usuario = loadJson($dataFile);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = htmlspecialchars(trim($_POST['username'])) ?? '';
    $password = htmlspecialchars(trim($_POST['password'])) ?? '';

    $novo = [
        "username" => $username,
        "password" => password_hash($password, PASSWORD_DEFAULT)
    ];

    $usuario[] = $novo;
    saveJson($dataFile, $usuario);
    header("Location: listarUser.php");
    exit;
} else {
    $_SESSION['error'] = "Usuário ou senha invalidos";
    header("Location: cadastroUser.php");
}