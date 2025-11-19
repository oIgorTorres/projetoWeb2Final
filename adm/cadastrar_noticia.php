<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Notícia</title>
</head>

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

     h1 {
            margin-bottom: 20px;
            color: #b50000ff;
            display: flex;
            justify-content: center;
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
             color: #b50000ff;
        }

        a{
            display: flex;
           margin-top: 20px;
           color: #b50000ff;
           font-weight: bold;
        }

</style>


<div>
<h1>Cadastrar Notícia</h1>

<body>
    
<form action="salvar_noticia.php" method="POST" enctype="multipart/form-data">

    <label>Título:</label>
    <input type="text" name="titulo" required>

    <label>Conteúdo:</label>
    <textarea name="conteudo" required></textarea>

    <label>Imagem da notícia:</label>
    <input type="file" name="imagem" accept="image/*">

    <button type="submit">Cadastrar</button>

</form>
<a href="gerenciar_noticias.php">Retornar</a>
</div>





</body>
</html>