<?php
require_once __DIR__ . '/../includes/csrf.php';
require_once "../includes/autenticarUsuario.php";
exigirLogin(['mae']);

$paginaAtual = "instituicoes";
require '../includes/headers/headerPagina.php';

$tipos = [
    'creche' => 'Creches',
    'ong' => 'ONGs',
    'cras' => 'CRAS',
    'escola' => 'Escolas públicas infantis'
];
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?= csrf_meta() ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amamae - Instituições de apoio</title>
    <link rel="icon" type="image/x-icon" href="../image/heart.png">
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/feed.css">
    <link rel="stylesheet" href="../css/postagens.css">
    <link rel="stylesheet" href="../css/instituicoesApoio.css">
    <script src="../js/preferencias.js"></script>
</head>

<body>


    <div class="container instituicoes-pagina">
        <a href="../feed.php" class="btn-voltar"><span class="btn-voltar__icone" aria-hidden="true">←</span> Voltar para
            o feed</a>
        <div class="instituicoes-topo">
            <h1>Instituições de apoio perto de você</h1>
            <p>Creches, ONGs, CRAS e escolas públicas de educação infantil, ordenadas pela distância do seu endereço.
            </p>
            <div class="localizacao" id="localizacao">
                <p class="localizacao-texto" id="localizacao-texto" role="status">Ordenado pelo endereço do seu
                    cadastro.</p>
                <button type="button" class="btn btn-primary localizacao-botao" id="localizacao-botao">Usar minha
                    localização</button>
            </div>
        </div>

        <div class="instituicoes-container">
            <div class="barra-esquerda">
                <aside class="filtro">
                    <h3>Tipo de instituição</h3>
                    <div class="categoria-opcoes">
                        <label class="filtro-option">
                            <input type="radio" name="tipo" value="" checked>
                            <span>Todas</span>
                        </label>
                        <?php foreach ($tipos as $chave => $rotulo): ?>
                            <label class="filtro-option">
                                <input type="radio" name="tipo" value="<?= htmlspecialchars($chave) ?>">
                                <span><?= htmlspecialchars($rotulo) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </aside>
            </div>

            <main>
                <p class="instituicoes-estado" id="instituicoes-estado" role="status">Carregando instituições...</p>
                <div class="instituicoes-lista" id="instituicoes-lista"></div>
            </main>
        </div>
    </div>

    <script src="../js/instituicoesApoio.js"></script>
    <script src="../js/feed_interacoes.js"></script>
    <script src="../js/preferencias.js"></script>
    <script src="../js/feed_sidebarEnotificacoes.js"></script>
    <script src="../js/logout-seguro.js"></script>
</body>

</html>