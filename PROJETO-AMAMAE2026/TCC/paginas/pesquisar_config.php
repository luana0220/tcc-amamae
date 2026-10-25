<?php

require '../config/conexao.php';
require_once '../includes/autenticarUsuario.php';
exigirLogin();

if (isset($_POST['input'])) {

    $input = trim($_POST['input']);
    $tipoAtual = $_SESSION['usuario_tipo'] ?? '';
    $query = "SELECT p.* FROM perfis p JOIN usuarios u ON u.id = p.usuario_id WHERE p.nome LIKE :input";
    if (in_array($tipoAtual, ['mae','doador'], true)) { $query .= " AND u.tipo = 'ong'"; }
    $query .= " LIMIT 50";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['input' => $input . '%']);

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($result) > 0) {
        foreach ($result as $row) {
            ?>
            <div class="card mb-2 shadow-sm profile-card mt-3" style="cursor:pointer"
                onclick="window.location.href='usuario.php?id=<?= $row['usuario_id'] ?>'">

                <div class="card-body d-flex align-items-center gap-3">

                    <img src="<?= htmlspecialchars($row['foto_perfil']) ?>" class="rounded-circle" width="50" height="50"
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
            <?php
        }
    } else {
        ?>
        <div class="alert alert-warning text-center mt-3">
            Nenhum resultado encontrado
        </div>
        <?php
    }
}
?>