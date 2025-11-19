<?php
session_start();
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_POST['id'];
$titulo = $_POST['titulo'];
$conteudo = $_POST['conteudo'];

// Upload de nova imagem (opcional)
if (!empty($_FILES['imagem']['name'])) {
    $nome_imagem = time() . "_" . basename($_FILES['imagem']['name']);
    $destino = "../imagens/" . $nome_imagem;
    move_uploaded_file($_FILES['imagem']['tmp_name'], $destino);

    // Atualiza com imagem nova
    $sql = "UPDATE noticias SET titulo = :titulo, conteudo = :conteudo, imagem = :imagem WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':imagem', $nome_imagem);
} else {
    // Atualiza sem alterar imagem
    $sql = "UPDATE noticias SET titulo = :titulo, conteudo = :conteudo WHERE id = :id";
    $stmt = $db->prepare($sql);
}

$stmt->bindValue(':titulo', $titulo);
$stmt->bindValue(':conteudo', $conteudo);
$stmt->bindValue(':id', $id);
$stmt->execute();

// Volta ao painel
header("Location: gerenciar_noticias.php");
exit();
