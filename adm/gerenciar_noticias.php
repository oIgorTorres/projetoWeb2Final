<?php
session_start();

require_once __DIR__ . '/../config/config.php';
include_once __DIR__ . '/../classes/Usuario.php';


// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit();
}


$usuario = new Usuario($db);

// Busca todas as notícias
$sql = "SELECT id, titulo, imagem, data_publicacao FROM noticias ORDER BY data_publicacao DESC";
$stmt = $db->query($sql);
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<style>

body{
         font-family: Arial, sans-serif;
            height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f4f4f4;
            line-height: 1.6;
    }

     h2 {
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #c80000ff;
        }

        a{
            font-family: Arial, sans-serif;
            color: #b50000ff;
           font-weight: bold;

        }

        table {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        text-align: center;
        box-sizing: border-box;
        margin-bottom: 20px;
    }

    #cad{
        display: flex;
        margin-bottom: -30px;

    }


</style>


<body>
    
<div>
<h2>Gerenciar Notícias</h2>

<a id="cad" href="cadastrar_noticia.php">Cadastrar nova notícia</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Imagem</th>
        <th>Data</th>
        <th>Ações</th>
    </tr>

<?php foreach ($noticias as $noticia): ?>
    
    <tr>
        <td><?= $noticia['id'] ?></td>
        <td><?= htmlspecialchars($noticia['titulo']) ?></td>
        <td>
        <?php if (!empty($noticia['imagem'])): ?>
            <img src="../imagens/<?= $noticia['imagem'] ?>" width="80">
        <?php endif; ?>
        </td>
        <td><?= $noticia['data_publicacao'] ?></td>
        <td>
    <a href="editar_noticia.php?id=<?= $noticia['id'] ?>">Editar</a> |
    <a href="excluir_noticia.php?id=<?= $noticia['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
</td>


        </td>
    </tr>
<?php endforeach; ?>
</table>
<a href="../logout.php">Fazer Logout</a>

</div>


</body>
</html>

