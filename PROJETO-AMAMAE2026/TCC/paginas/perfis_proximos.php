<?php
require '../config/conexao.php';
session_start();

$usuario_id = $_SESSION['usuario_id'];

$query_user = $pdo->prepare("SELECT cidade, estado FROM perfis WHERE id = :id");
$query_user->execute(['id' => $usuario_id]);
$usuario = $query_user->fetch(PDO::FETCH_ASSOC);

$cidade_usuario = $usuario['cidade'];
$estado_usuario = $usuario['estado'];

$query = $pdo->prepare("
    SELECT *, (cidade = :cidade_usuario) AS mesma_cidade
    FROM perfis
    WHERE estado = :estado_usuario AND id != :id_usuario
    ORDER BY mesma_cidade DESC, nome ASC
");
$query->execute([
    'cidade_usuario' => $cidade_usuario,
    'estado_usuario' => $estado_usuario,
    'id_usuario' => $usuario_id
]);

$result = $query->fetchAll(PDO::FETCH_ASSOC);

if (count($result) > 0) {
    foreach ($result as $row) {
        echo '
        <div class="profile-card" onclick="window.location.href=\'usuario.php?id=' . htmlspecialchars($row['id']) . '\'">
            <img src="' . htmlspecialchars($row['foto_perfil']) . '" alt="Foto de perfil" class="profile-img">
            <div class="profile-info">
                <p class="profile-name">' . htmlspecialchars($row['nome']) . '</p>
                <p class="profile-city">' . htmlspecialchars($row['cidade']) . '</p>
            </div>
        </div>';
    }
} else {
    echo "<p class='text-danger text-center mt-3'>Nenhum perfil próximo encontrado.</p>";
}
?>
