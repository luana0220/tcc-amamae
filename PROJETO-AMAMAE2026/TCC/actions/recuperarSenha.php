<?php
require_once __DIR__ . '/../includes/csrf.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/recuperacaoSenha.css">
    <title>Recuperação de senha</title>
</head>

<body>
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm p-4">
            <h3>Insira o email vinculado a conta</h3>
            <form id="formulario" action="enviarEmail_senha.php" method="POST">
    <?= csrf_campo() ?>
                <?= csrf_campo() ?>
                <div class="mb-3">
                    <label for="nome" class="form-label">Email cadastrado: </label>
                    <input id="nome" type="email" name="email" placeholder="Ex: josesilva@gmail.com"
                        class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Enviar código</button>
            </form>
            <br><br>
        </div>
    </div>
</body>

</html>