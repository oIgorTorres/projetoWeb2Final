<?php
require_once __DIR__ . '/../config/config.php';

if (!isset($_GET['id'])) {
    die("ID inválido.");
}

$id = intval($_GET['id']);

// 1. Buscar a imagem antes de excluir
$sql = "SELECT imagem FROM noticias WHERE id = :id";
$stmt = $db->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$noticia = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$noticia) {
    die("Notícia não encontrada.");
}

// 2. Apagar a imagem (se existir)
if (!empty($noticia['imagem'])) {
    $caminho = __DIR__ . '/../imagens/' . $noticia['imagem'];
    if (file_exists($caminho)) {
        unlink($caminho); // remove o arquivo
    }
}

// 3. Deletar do banco
$sql = "DELETE FROM noticias WHERE id = :id";
$stmt = $db->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

// 4. Voltar para a lista
header("Location: gerenciar_noticias.php");
exit;
