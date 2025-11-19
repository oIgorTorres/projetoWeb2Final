<?php
session_start();
require_once '../config/config.php'; // conexão PDO

$titulo = $_POST['titulo'] ?? null;
$conteudo = $_POST['conteudo'] ?? null;

// Pegando o usuário logado
$usuario_id = $_SESSION['usuario_id'] ?? null;

// PROCESSA A IMAGEM ---------------------------------
$nomeImagem = null;

if (!empty($_FILES['imagem']['name'])) {
    $arquivo = $_FILES['imagem'];
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

    // extensões permitidas
    $permitidas = ['jpg','jpeg','png','gif','webp'];

    if (in_array($extensao, $permitidas)) {

        // nome único
        $nomeImagem = uniqid('img_') . '.' . $extensao;

        move_uploaded_file($arquivo['tmp_name'], __DIR__ . '/../imagens/' . $nomeImagem);
    }
}

// SALVA NO BANCO -------------------------------------
$sql = "INSERT INTO noticias (titulo, imagem, conteudo, usuario_id) 
        VALUES (:titulo, :imagem, :conteudo, :usuario_id)";

$stmt = $db->prepare($sql);
$stmt->bindParam(':titulo', $titulo);
$stmt->bindParam(':imagem', $nomeImagem);
$stmt->bindParam(':conteudo', $conteudo);
$stmt->bindParam(':usuario_id', $usuario_id);

$stmt->execute();

header("Location: ../index.php");
exit;
