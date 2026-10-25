<?php
require_once __DIR__ . '/../includes/csrf.php';
//verifica se a sessão já foi iniciada, se não tiver sido o programa inicia a sessao
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//verifica se existe um código na sessão, se não existir redireciona para recuperar senha
if (!isset($_SESSION['codigo_recuperacao'])) {
    header("Location: recuperarSenha.php");
    exit;
}

//verifica se o usuário existe
if (!isset($_SESSION['usuario_recuperacao_id'])) {
    header("Location: recuperarSenha.php");
    exit;
}


//verifica se o código expirou
if (time() > $_SESSION['codigo_expira']) {

    unset(
        $_SESSION['codigo_recuperacao'],
        $_SESSION['codigo_expira']
    );

    $erro = "O código expirou. Solicite um novo.";
    $codigoExpirado = true;
}

//inicializa o numero de tentativas
if (!isset($_SESSION['tentativas_codigo'])) {
    $_SESSION['tentativas_codigo'] = 0;
}

//limita o numeor de tentativas em 5
if ($_SESSION['tentativas_codigo'] >= 5) {

    unset(
        $_SESSION['codigo_recuperacao'],
        $_SESSION['codigo_expira'],
        $_SESSION['tentativas_codigo']
    );

    $erro = "Você excedeu o número de tentativas.";

}

//pega apenas as requisições via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_exigir();

    $digitos = $_POST['codigo'] ?? [];

    if (count($digitos) != 6) {
        $erro = "Digite os 6 números.";
    }

    foreach ($digitos as $digito) {
        if (!ctype_digit($digito)) {
            $erro = "Digite apenas números.";
            break;
        }

    }
    if (!empty($digitos)) {
        if (!isset($erro)) {
            $codigoDigitado = implode('', $digitos);
            $codigoCorreto = $_SESSION['codigo_recuperacao'];

            if ($codigoDigitado === $codigoCorreto) {

                $_SESSION['codigo_verificado'] = true;
                session_regenerate_id(true); //regenera o id parra garantir segurança
                unset($_SESSION['codigo_recuperacao'], $_SESSION['codigo_expira'], $_SESSION['email_recuperacao']);
                // limpa o contador
                unset($_SESSION['tentativas_codigo']);
                header("Location: redefinirSenha.php");
                exit;

            } else {
                $_SESSION['tentativas_codigo']++;
                $erro = "Código inválido.";
            }
        }
    }
}

$email = $_SESSION['email_recuperacao'];
list($usuario, $dominio) = explode('@', $email);
$usuarioMascarado = substr($usuario, 0, 1) . str_repeat('*', strlen($usuario) - 1);
$emailMascarado = $usuarioMascarado . '@' . $dominio;

$restantes = 5 - $_SESSION['tentativas_codigo'];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/verificarCodigo.css">
    <title>Verificar código</title>
</head>

<body>

    <div class="container-verificacao">

        <div class="card-verificacao">
            <div class="cabecalho">
                <h2>🔐 Verificação de código</h2>
                <p class="descricao">Digite o código de 6 dígitos enviado para</p>
                <p class="email"><?= htmlspecialchars($emailMascarado) ?></p>
            </div>

            <div class="temporizador">
                <i class="bi bi-clock"></i>
                <span id="contador"></span>
            </div>

            <form method="POST">
    <?= csrf_campo() ?>
                <?= csrf_campo() ?>

                <div class="codigo-container">

                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" <?=isset($codigoExpirado) ? 'disabled' : ""?>>
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" <?=isset($codigoExpirado) ? 'disabled' : ""?>>
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" <?=isset($codigoExpirado) ? 'disabled' : ""?>>
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" <?=isset($codigoExpirado) ? 'disabled' : ""?>>
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" <?=isset($codigoExpirado) ? 'disabled' : ""?>>
                    <input type="text" maxlength="1" class="codigo-input" name="codigo[]" <?=isset($codigoExpirado) ? 'disabled' : ""?>>

                </div>

                <?php if (isset($erro)): ?>
                    <div class="alert alert-danger mt-3">
                        <?= $erro ?>
                    </div>
                <?php endif; ?>
                <div class="tentativas">Tentativas restantes: <strong><?= $restantes ?> de 5
            ,</strong></div>
                <button class="btn btn-primary w-100 mt-3"  <?= isset($codigoExpirado) ? "disabled" : "" ?>>Verificar código</button>

            </form>
            <div class="acoes">
                <a href="#">Reenviar código</a>
                <a href="recuperarSenha.php">Informar outro e-mail</a>
            </div>
        </div>
    </div>
    <script>
        const tempoExpiracao = <?= $_SESSION['codigo_expira'] ?>;
    </script>
    <script src="../js/verificarCodigo.js"></script>
</body>

</html>