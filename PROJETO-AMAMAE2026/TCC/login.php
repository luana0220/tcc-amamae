<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erros_login = isset($_SESSION['erros_login']) ? $_SESSION['erros_login'] : [];
$cnpj = isset($_SESSION['dados_login']['cnpj']) ? $_SESSION['dados_login']['cnpj'] : '';

unset($_SESSION['erros_login']);
unset($_SESSION['dados_login']);

$sucesso_cadastro = isset($_GET['sucesso']) && $_GET['sucesso'] == '1';

if (isset($_SESSION['usuario_logado'])) {
    header("Location: feed.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login da ONG</title>
    <link rel="icon" type="image/x-icon" href="image/heart.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css" />
    <link rel="stylesheet" href="css responsivo/login_responsivo.css" />
</head>

<body>
    <div class="voltar">
        <a href="home.html" class="btn-home" title="Voltar para home">
            <img src="image/home.png" width="60" height="60" />
        </a>
    </div>
    <div class="containerLogin">
        <div class="avisoCadastro">
            <h4>Seja Bem-Vindo!</h4>
            <p>Faça Login em sua conta para continuar seu trajeto.</p>
            <small>Ainda não possui uma conta cadastrada? <br>
                <a href="../cadastro_doador.php" class="btn btn-primary btnCad">Faça se cadastro</a>
            </small>
        </div>
       
        <div class="login">
             <div class="tabContainer">
                <a href="actions/logins/login_mae.php" title="Login Mãe">
                    <div class="tab">Mamãe</div>
                </a>

                <a href="actions/logins/login_doador.php" title="Login Doador">
                    <div class="tab">Doador</div>
                </a>

                <a href="login.php" title="Login ONG">
                    <div class="tab active">ONG</div>
                </a>
            </div>
            <div class="login-box">
                <h4 class="text-center mb-4">Login da ONG</h4>

                <?php if (!empty($erros_login)): ?>
                    <div class="alert alert-danger erros">
                        <ul class="mb-0">
                            <?php foreach ($erros_login as $erro): ?>
                                <li><?php echo htmlspecialchars($erro); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($sucesso_cadastro): ?>
                    <div class="alert alert-success">
                        Cadastro realizado com sucesso! <br /> Faça login para continuar.
                    </div>
                <?php endif; ?>

                <form action="actions/processarLogin_CNPJ.php" method="POST">
                    <div class="mb-3">
                        <label for="cnpj" class="form-label">CNPJ</label>
                        <input type="text" placeholder="CNPJ" class="form-control" id="cnpj" name="cnpj"
                            value="<?php echo htmlspecialchars($cnpj); ?>" required />
                    </div>
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" placeholder="Senha" class="form-control" id="senha" name="senha"
                            required />
                    </div>
                    <button type="submit" class="btn w-100 text-white">ENTRAR</button>
                </form>
                <a href="recuperarSenha.php">Esqueci minha senha</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>



</html>