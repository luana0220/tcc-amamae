<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../config/conexao.php';


require_once '../includes/autenticarUsuario.php';
exigirLogin();// qualquer usuário logado


$usuario_id = $_SESSION['usuario_id'];

$query_user = $pdo->prepare("SELECT cidade, estado FROM perfis WHERE usuario_id = :id");
$query_user->execute(['id' => $usuario_id]);
$usuario = $query_user->fetch(PDO::FETCH_ASSOC);

$cidade_usuario = $usuario['cidade'];
$estado_usuario = $usuario['estado'];

$query = $pdo->prepare("
    SELECT p.*, (p.cidade = :cidade_usuario) AS mesma_cidade
    FROM perfis p
    JOIN usuarios u ON u.id = p.usuario_id
    WHERE p.estado = :estado_usuario AND p.usuario_id != :id_usuario
      AND (:tipo_atual = 'ong' OR u.tipo = 'ong')
    ORDER BY mesma_cidade DESC, nome ASC
");
$query->execute([
    'cidade_usuario' => $cidade_usuario,
    'estado_usuario' => $estado_usuario,
    'id_usuario' => $usuario_id,
    'tipo_atual' => $_SESSION['usuario_tipo'] ?? ''
]);

$result = $query->fetchAll(PDO::FETCH_ASSOC);

if (count($result) > 0) {
    foreach ($result as $row) {
        ?>

        <body>
            <div class="card mb-2 shadow-sm profile-card mt-3 border border-light" style="cursor:pointer"
                onclick="window.location.href='usuario.php?id=<?= $row['usuario_id'] ?>'">

                <div class="card-body d-flex align-items-center gap-3">

                    <img src="../<?= htmlspecialchars($profile_user['foto_perfil'] ?? 'image/semPerfil.png') ?>" class="rounded-circle" width="50" height="50"
                        alt="Foto de perfil">

                    <div class="flex-grow-1">
                        <h6 class="mb-0">
                            <?= htmlspecialchars($row['nome']) ?>
                        </h6>

                        <small class="text-muted">
                            <?= htmlspecialchars($row['cidade']) ?>
                        </small>
                    </div>

                    <i class="bi bi-chevron-right"></i>

                </div>
            </div>
            <script src="../js/preferencias.js"></script>
            <script>
                const fontSizeSelect = document.getElementById("fontSize");
                const themeSelect = document.getElementById("theme");

                fontSizeSelect.addEventListener("change", () => {
                    localStorage.setItem("fontSize", fontSizeSelect.value);
                    aplicarPreferencias();
                });

                themeSelect.addEventListener("change", () => {
                    localStorage.setItem("theme", themeSelect.value);
                    aplicarPreferencias();
                });

                window.addEventListener("DOMContentLoaded", () => {
                    if (localStorage.getItem("fontSize")) {
                        fontSizeSelect.value = localStorage.getItem("fontSize");
                    }
                    if (localStorage.getItem("theme")) {
                        themeSelect.value = localStorage.getItem("theme");
                    }
                    aplicarPreferencias();
                });
            </script>
        </body>

        <?php
    }
} else {
    ?>
    <div class="alert alert-warning text-center mt-3">
        Nenhum resultado encontrado
    </div>
    <?php
}
?>