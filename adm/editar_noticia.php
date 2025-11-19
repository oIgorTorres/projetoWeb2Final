<?php
session_start();
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("ID inválido.");
}

$id = $_GET['id'];

$sql = "SELECT * FROM noticias WHERE id = :id";
$stmt = $db->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$noticia = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$noticia) {
    die("Notícia não encontrada.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Notícia</title>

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

     textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        text-align: center;
        box-sizing: border-box;
        margin-bottom: 20px;
    }

    input[type="file"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        text-align: center;
        box-sizing: border-box;
        margin-bottom: 20px;
    }

        button[type="submit"] {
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

        .mensagem{
             color: #ff0d00ff;
        }

        #ti{
            display: flex;
            justify-content: center;
            color: #b50000ff;
        }

        a{
            display: flex;
           margin-top: 20px;
           color: #b50000ff;
           font-weight: bold;
        }

    </style>

</head>

<body>

<div>
<h1 id="ti">Editar Notícia</h1>

<form action="salvar_edicao.php" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $noticia['id'] ?>">

    <label>Título:</label>
    <input type="text" name="titulo" value="<?= htmlspecialchars($noticia['titulo']) ?>" required>

    <label>Conteúdo:</label>
    <textarea name="conteudo" required><?= htmlspecialchars($noticia['conteudo']) ?></textarea>

    <label>Imagem atual:</label><br>
    <?php if (!empty($noticia['imagem'])): ?>
        <img src="../imagens/<?= $noticia['imagem'] ?>" width="120"><br><br>
    <?php endif; ?>

    <label>Alterar imagem (opcional):</label>
    <input type="file" name="imagem" accept="image/*">

    <button type="submit">Salvar Alterações</button>

</form>
<a href="gerenciar_noticias.php">Retornar</a>
</div>

</body>
</html>
