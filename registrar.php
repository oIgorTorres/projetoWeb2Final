<?php
include_once './config/config.php';
include_once './classes/Usuario.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = new Usuario($db);
    $nome = $_POST['nome'];
    $sexo = $_POST['sexo'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $usuario->criar($nome, $sexo, $email, $senha);
    header('Location: ./adm/gerenciar_noticias.php');
    exit();
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Usuário</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>

<style>

    body{
         font-family: Arial, sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f0f2f5;
    }

     h2 {
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        input[type="text"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        text-align: center;
        box-sizing: border-box;
        margin-bottom: 20px;
    }

     input[type="email"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        text-align: center;
        box-sizing: border-box;
        margin-bottom: 20px;
    }

     input[type="password"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        text-align: center;
        box-sizing: border-box;
        margin-bottom: 20px;
    }

        input[type="submit"] {
            background-color: #d30000ff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #b50000ff;
        }

</style>

<div>
    <h1>Registrar Usuário</h1>

    <form method="POST">

        <label for="nome">Nome:</label>
        <input type="text" name="nome" required>
        
        <br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label for="senha">Senha:</label>
        <input type="password" name="senha" required>

        <br><br>

        <label>Sexo:</label>
        <label for="masculino"> <input type="radio" id="masculino" name="sexo" value="M" required> Masculino </label>
        <label for="feminino"> <input type="radio" id="feminino" name="sexo" value="F" required> Feminino </label>

        <input type="submit" value="Registrar">

        <p>Já uma conta? <a href="./login.php">Faça login aqui</a></p>
    </form>
    </div>
</body>
</html>
