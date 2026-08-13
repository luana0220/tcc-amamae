<?php
session_start();
require_once '../config/conexao.php';

if (!isset($_SESSION['usuario_id']))
    exit;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fotoPerfil'])) {
    $arquivo = $_FILES['fotoPerfil'];
    $ext = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

    if ($ext !== 'jpg' && $ext !== 'jpeg')
        die("Apenas JPG permitido.");

    $tamanho = 150;

    $imagem = imagecreatefromjpeg($arquivo['tmp_name']);
    $largura = imagesx($imagem);
    $altura = imagesy($imagem);
    $min = min($largura, $altura);
    $x = ($largura - $min) / 2;
    $y = ($altura - $min) / 2;

    $nova = imagecreatetruecolor($tamanho, $tamanho);
    imagecopyresampled($nova, $imagem, 0, 0, $x, $y, $tamanho, $tamanho, $min, $min);

    $pasta = __DIR__ . '/../uploads/perfis/';
    if (!is_dir($pasta)) {
        if (!mkdir($pasta, 0755, true)) {
            die('Não foi possível criar a pasta.');
        }
    }
    $novoNome = 'perfil_' . $_SESSION['usuario_id'] . '_' . uniqid() . '.jpg';
    $caminhoCompleto = $pasta . $novoNome;
    if (!imagejpeg($nova, $caminhoCompleto, 90)) {
        die('Não foi possível salvar a imagem.');
    }

    imagedestroy($imagem);
    imagedestroy($nova);

    $sql = "UPDATE perfis SET foto_perfil = :foto WHERE usuario_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'foto' => $caminhoCompleto,
        'id' => $_SESSION['usuario_id']
    ]);

    header("Location: ../paginas/usuario.php?upload=sucesso");
    exit;
}
?>