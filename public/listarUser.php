<?php
session_start();

if (!$_SESSION['logado']) {
    header("Location: formLogin.php");
    exit;
}

require "../app/functions.php";

$dataUserFile = "../app/users.json";
$usuario = loadJson($dataUserFile);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de Itens</title>
</head>
<body>
    <a href="../index.php">Início</a><br>
    <a href="formCadastroUser.php">Cadastrar Usuários</a>

    <h1>Listagem de Usuários Cadastrados</h1>

    <table border="1">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Senha</th>
            </tr>
        </thead>

        <tbody>
        <?php
            foreach($usuario as $usuario):
               ?>
                <tr>
                    <td><?= $usuario['username'] ?></td>
                    <td><?= $usuario['password'] ?></td>
                </tr>   
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>