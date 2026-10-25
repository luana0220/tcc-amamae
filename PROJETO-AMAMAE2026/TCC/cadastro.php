<?php
require_once __DIR__ . '/includes/csrf.php';

if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erros = isset($_SESSION['erros_cadastro']) ? $_SESSION['erros_cadastro'] : [];
$cnpj = isset($_SESSION['dados_cadastro']['cnpj']) ? $_SESSION['dados_cadastro']['cnpj'] : '';
$email = isset($_SESSION['dados_cadastro']['email']) ? $_SESSION['dados_cadastro']['email'] : '';
$responsavel = isset($_SESSION['dados_cadastro']['responsavel']) ? $_SESSION['dados_cadastro']['responsavel'] : '';
$cidade = isset($_SESSION['dados_cadastro']['cidade']) ? $_SESSION['dados_cadastro']['cidade'] : '';
$estado = isset($_SESSION['dados_cadastro']['estado']) ? $_SESSION['dados_cadastro']['estado'] : '';

unset($_SESSION['erros_cadastro']);
unset($_SESSION['dados_cadastro']);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cadastro da ONG</title>
    <script src="js/preferencias.js"></script>
    <link rel="icon" type="image/x-icon" href="image/heart.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/cadastro.css">
</head>

<body>
    <div class="voltar">
        <a href="home.html" class="btn-home" title="Voltar para home">
            <img src="image/home.png" width="60" height="60" alt="Imagem 'home' do site">
        </a>
    </div>
   <div class="containerCadastro">
        <div class="avisoLogin">
            <h4>Conecte-se conosco, ONG!</h4>
            <p>Cadastre-se com seus dados e participe de nosso projeto.</p>
            <small>Já possui uma conta cadastrada? <br>
                <a href="login.php" class="btn btn-primary btnLogin" title="Ir para a página de login">Faça o Login</a>
            </small>
        </div>
        <div class="cadastro">
            <div class="tabContainer">
                <a href="actions/cadastro_mae.php" title="Cadastro Mãe">
                    <div class="tab">Mamãe</div>
                </a>

                <a href="actions/cadastro_doador.php" title="Cadastro Doador">
                    <div class="tab">Doador</div>
                </a>

                <a href="cadastro.php" title="Cadastro ONG">
                    <div class="tab active">ONG</div>
                </a>
            </div>

            <div class="cadastro-box">
                <h4 class="text-center mb-4">Criar conta da ONG</h4>

               <?php if (!empty($erros)): ?>
                    <div class="alert alert-danger erros">
                        <ul>
                            <?php foreach ($erros as $erro): ?>
                                <li><?php echo htmlspecialchars($erro); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

               <form action="actions/processarCadastro_CNPJ.php" method="POST">
    <?= csrf_campo() ?>
                    <div class="mb-3">
                        <label for="cnpj" class="form-label">CNPJ</label>
                        <input type="text" placeholder="CNPJ" class="form-control" id="cnpj" name="cnpj"
                            value="<?php echo htmlspecialchars($cnpj); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>"
                            class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="responsavel" class="form-label">Responsável pela ONG</label>
                        <input type="responsavel" placeholder="Responsável (nome e sobrenome)"
                            value="<?php echo htmlspecialchars($responsavel); ?>" class="form-control" id="responsavel"
                            name="responsavel" required>
                    </div>
                    <div class="mb-3">
                        <label for="cidade" class="form-label">Cidade</label>
                        <input type="cidade" placeholder="Cidade" value="<?php echo htmlspecialchars($cidade); ?>"
                            class="form-control" id="cidade" name="cidade" required>
                    </div>
                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado</label>
                        <input type="estado" placeholder="Estado" value="<?php echo htmlspecialchars($estado); ?>"
                            class="form-control" id="estado" name="estado" required>
                    </div>
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" placeholder="Senha" class="form-control" id="senha" name="senha"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="confirmar_senha">Confirme a senha:</label>
                        <input type="password" placeholder="Confirme" class="form-control" id="confirmar_senha"
                            name="confirmar_senha" required>
                    </div>
                    <button type="submit" class="btn w-100 text-white">CADASTRAR</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>