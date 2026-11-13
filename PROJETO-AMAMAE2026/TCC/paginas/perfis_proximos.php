<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../includes/autenticarUsuario.php';

exigirLogin();

$usuario_id = (int) $_SESSION['usuario_id'];
$tipoUsuario = $_SESSION['usuario_tipo'] ?? '';

$query_user = $pdo->prepare("SELECT cidade, estado FROM perfis WHERE usuario_id = :id");
$query_user->execute(['id' => $usuario_id]);
$usuario = $query_user->fetch(PDO::FETCH_ASSOC);

if (!$usuario || empty($usuario['estado'])) {
    echo '<div class="alert alert-warning">Localização não cadastrada.</div>';
    exit;
}

$cidade_usuario = $usuario['cidade'];
$estado_usuario = $usuario['estado'];

$sql = "
    SELECT p.*, (p.cidade = :cidade_usuario) AS mesma_cidade
    FROM perfis p
    JOIN usuarios u ON u.id = p.usuario_id
    WHERE p.estado = :estado_usuario AND p.usuario_id != :id_usuario
      AND (:tipo_atual = 'ong' OR u.tipo = 'ong')
    ORDER BY mesma_cidade DESC, nome ASC
";


$query = $pdo->prepare($sql);
$query->execute([
    'cidade_usuario' => $cidade_usuario,
    'estado_usuario' => $estado_usuario,
    'id_usuario' => $usuario_id,
    'tipo_atual' => $_SESSION['usuario_tipo'] ?? ''
]);

$result = $query->fetchAll(PDO::FETCH_ASSOC);
$baseurl = "/TCC-Amamae/PROJETO-AMAMAE2026/TCC/";
?>

<?php if (!empty($result)): ?>
    <?php foreach ($result as $row): ?>
        <?php
        $nomeFoto = $row['foto_perfil'] ?? '';

        if (!empty($nomeFoto)) {
            $foto = $baseurl . 'uploads/perfis/' . basename($nomeFoto);
        } else {
            $foto = $baseurl . 'image/semPerfil.png';
        }
        ?>

        <div class="card mb-2 shadow-sm profile-card mt-3 border border-light" style="cursor:pointer"
            onclick="window.location.href='paginas/usuario.php?id=<?= (int) $row['usuario_id'] ?>'">
            <div class="card-body d-flex align-items-center gap-3">

                <img src="<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8') ?>" class="rounded-circle" width="50" height="50"
                    alt="Foto de perfil"  onerror="this.onerror=null;this.src='<?= htmlspecialchars($baseurl . 'image/semPerfil.png', ENT_QUOTES, 'UTF-8') ?>';">

                <div class="flex-grow-1">
                    <h6 class="mb-0">
                        <?= htmlspecialchars($row['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </h6>

                    <small class="text-muted">
                        <?= htmlspecialchars($row['cidade'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </small>
                </div>

                <i class="bi bi-chevron-right"></i>

            </div>
        </div>

    <?php endforeach; ?>
<?php else: ?>
    <div class="alert alert-warning text-center mt-3">
        Nenhum resultado encontrado.
    </div>
<?php endif; ?>