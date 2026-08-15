<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../includes/autenticarUsuario.php';
exigirLogin(['ong']);// qualquer usuário logado

$email_usuario = $_SESSION['usuario_email'];
$nome_usuario = $_SESSION['usuario_nome'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
        <div class="container">
            <a class="navbar-brand" href="#">Dashboard</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../actions/logins/logout.php">Sair</a>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5>Bem-vindo!</h5>
                    </div>
                    <div class="card-body">
                        <h4>Olá, <?php echo htmlspecialchars($nome_usuario); ?>!</h4>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($email_usuario); ?></p>
                        <p>Você está logado com sucesso no sistema.</p>
                        <div class="mt-4">
                            <a href="../actions/logins/logout.php" class="btn btn-danger">Fazer Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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

</html>