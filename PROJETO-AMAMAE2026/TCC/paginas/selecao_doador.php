<?php
session_start();
require '../config/conexao.php';

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    header('Location: ../actions/logins/login_doador.php');
    exit;
}

if ($_SESSION['usuario_tipo'] !== 'doador') {
    header('Location: ../feed.php');
    exit;
}

if (isset($_SESSION['tipo_doador_selecionado'])) {
    header('Location: ../feed.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo_doador = $_POST['tipo_doador'];
    $_SESSION['tipo_doador_selecionado'] = $tipo_doador;
    
    if ($tipo_doador === 'ajudar') {
        header('Location: ../feed.php');
    } else {
        header('Location: ../feed.php?abrir_postagem=true');
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amamae - Como você quer ajudar?</title>
    <link rel="stylesheet" href="../css/selecao_doador.css">
    <link rel="icon" type="../image/x-icon" href="../image/heart.png">
</head>
<body>
    <div class="container-selecao">
        <div class="card-selecao">
            <h1>Como você quer ajudar?</h1>
            <p class="subtitulo">Escolha a opção que melhor representa sua intenção</p>
            
            <form method="POST" class="opcoes-doador">
                <div class="opcao-item">
                    <input type="radio" name="tipo_doador" value="ajudar" id="ajudar" class="opcao-input">
                    <label for="ajudar" class="opcao-label">
                        <div class="opcao-icon"></div>
                        <div class="opcao-content">
                            <h3>Ajudar quem precisa</h3>
                            <p>Visualizar necessidades da comunidade e oferecer suporte</p>
                        </div>
                    </label>
                </div>
                
                <div class="opcao-item">
                    <input type="radio" name="tipo_doador" value="doar" id="doar" class="opcao-input">
                    <label for="doar" class="opcao-label">
                        <div class="opcao-icon"></div>
                        <div class="opcao-content">
                            <h3>Doar algo que possuo</h3>
                            <p>Criar anúncio para doar itens que tenho disponíveis</p>
                        </div>
                    </label>
                </div>
                
                <button type="submit" class="btn-continuar" disabled>Continuar</button>
            </form>
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('.opcao-input');
        const btnContinuar = document.querySelector('.btn-continuar');
        
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                if (document.querySelector('.opcao-input:checked')) {
                    btnContinuar.disabled = false;
                }
            });
        });
    </script>
</body>
</html>