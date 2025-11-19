<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre o projeto</title>
    <link rel="stylesheet" href="style.css">

</head>


<body>
    
<?php include './templates/cabecalho.php'; ?>

<div class="sobre-container">

    <h1 id="ti1">Sobre o Projeto</h1>

    <p>
        Este portal foi desenvolvido com o intuito de aprender melhor a linguagem php, além de outros materiais que foram utilizados para desenvolver este portal de noticias.
    </p>

    <h2>Como o sistema funciona</h2>

    <p>O portal possui uma área administrativa protegida por login, onde é possível:</p>

    <ul>
        <li>Cadastrar novas notícias</li>
        <li>Enviar imagens para cada matéria</li>
        <li>Editar e excluir conteúdos</li>
        <li>Gerenciar usuários (opcional)</li>
    </ul>

    <p>Na área pública, os visitantes podem visualizar as notícias cadastradas no banco de dados.</p>

    <h2>Tecnologias utilizadas</h2>

    <ul>
        <li>PHP 8+</li>
        <li>MySQL / MariaDB</li>
        <li>HTML5 e CSS3</li>
        <li>XAMPP como ambiente local</li>
    </ul>

    <h2>Sobre o desenvolvedor</h2>

    <p>
        Este projeto foi criado por Igor Torres como parte de estudos em desenvolvimento web,
        focando em PHP, banco de dados e criação de portais dinâmicos.
    </p>

</div>

<?php include './templates/rodape.php'; ?>

</body>
</html>
