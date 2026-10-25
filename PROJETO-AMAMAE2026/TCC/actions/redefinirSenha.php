<?php
require_once __DIR__ . '/../includes/csrf.php';

session_start();

if (!isset($_SESSION['codigo_verificado']) || $_SESSION['codigo_verificado'] !== true) {
    header('Location: recuperarSenha.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Redefinir senha</title>
</head>

<body>
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h2>Redefinir senha</h2>
            <form action="salvarNovaSenha.php" method="POST">
    <?= csrf_campo() ?>
                <?= csrf_campo() ?>
                <div class="mb-3">
                    <label for="senha" class="form-label">Nova senha</label>
                    <input type="password" name="senha" id="senha" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="confirmarSenha" class="form-label">Confirmar nova senha</label>
                    <input type="password" name="confirmarSenha" id="confirmarSenha" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Redefinir senha</button>
            </form>
        </div>
    </div>
</body>

</html>